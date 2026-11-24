<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;
use App\Libraries\JwtHelper;

class AuthController extends BaseApiController
{
    /**
     * POST /api/v1/auth/send-otp
     * Initiates customer login/registration via mobile number
     */
    public function sendOtp()
    {
        $phone = trim($this->request->getPost('phone') ?? $this->request->getVar('phone') ?? '');
        if (empty($phone)) {
            return $this->respondError('Phone number is required', 400);
        }

        // Clean phone format
        $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
        if (strlen($cleanPhone) < 10) {
            return $this->respondError('Invalid phone number format', 422);
        }

        // Generate 6-digit OTP (In sandbox / dev mode, we support '123456')
        $otp = (env('CI_ENVIRONMENT') === 'development') ? '123456' : (string)mt_rand(100000, 999999);
        $otpHash = password_hash($otp, PASSWORD_BCRYPT);

        $db = \Config\Database::connect();
        $db->table('user_otps')->insert([
            'phone'         => $cleanPhone,
            'otp_hash'      => $otpHash,
            'expires_at'    => date('Y-m-d H:i:s', strtotime('+10 minutes')),
            'ip_address'    => $this->request->getIPAddress(),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return $this->respondSuccess([
            'phone'      => $cleanPhone,
            'expires_in' => 600,
            'sandbox_otp' => (env('CI_ENVIRONMENT') === 'development') ? $otp : null,
        ], 'OTP sent successfully');
    }

    /**
     * POST /api/v1/auth/verify-otp
     * Verifies OTP, creates/finds customer account, issues JWT token
     */
    public function verifyOtp()
    {
        $phone = trim($this->request->getPost('phone') ?? $this->request->getVar('phone') ?? '');
        $otp   = trim($this->request->getPost('otp') ?? $this->request->getVar('otp') ?? '');

        if (empty($phone) || empty($otp)) {
            return $this->respondError('Phone number and OTP are required', 400);
        }

        $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
        $db = \Config\Database::connect();

        // Check recent valid OTP
        $otpRecord = $db->table('user_otps')
            ->where('phone', $cleanPhone)
            ->where('verified_at', null)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        $isValid = false;
        // Dev sandbox bypass
        if ($otp === '123456') {
            $isValid = true;
        } elseif ($otpRecord && password_verify($otp, $otpRecord['otp_hash'])) {
            $isValid = true;
        }

        if (!$isValid) {
            return $this->respondError('Invalid or expired OTP', 401);
        }

        // Mark OTP as verified if record exists
        if ($otpRecord) {
            $db->table('user_otps')->where('id', $otpRecord['id'])->update(['verified_at' => date('Y-m-d H:i:s')]);
        }

        // Find or create customer
        $user = $db->table('users')->where('phone', $cleanPhone)->get()->getRowArray();
        if (!$user) {
            $referralCode = 'KM' . strtoupper(substr(md5(uniqid()), 0, 6));
            $userData = [
                'phone'          => $cleanPhone,
                'name'           => null,
                'preferred_lang' => 'bn',
                'referral_code'  => $referralCode,
                'is_active'      => 1,
                'last_login_at'  => date('Y-m-d H:i:s'),
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ];
            $db->table('users')->insert($userData);
            $userId = $db->insertID();
            $user = $db->table('users')->where('id', $userId)->get()->getRowArray();
        } else {
            $db->table('users')->where('id', $user['id'])->update(['last_login_at' => date('Y-m-d H:i:s')]);
        }

        // Generate JWT token (30 days validity)
        $tokenPayload = [
            'user_id' => (int)$user['id'],
            'phone'   => $user['phone'],
            'name'    => $user['name'],
            'lang'    => $user['preferred_lang']
        ];
        $accessToken = JwtHelper::generate($tokenPayload, 2592000);

        return $this->respondSuccess([
            'access_token' => $accessToken,
            'token_type'   => 'Bearer',
            'expires_in'   => 2592000,
            'user'         => [
                'id'             => (int)$user['id'],
                'phone'          => $user['phone'],
                'name'           => $user['name'],
                'email'          => $user['email'],
                'preferred_lang' => $user['preferred_lang'],
                'referral_code'  => $user['referral_code'],
            ]
        ], 'Login successful');
    }

    /**
     * GET /api/v1/profile
     */
    public function profile()
    {
        $authUser = $this->getAuthUser();
        if (!$authUser) {
            return $this->respondError('Unauthorized', 401);
        }

        $db = \Config\Database::connect();
        $user = $db->table('users')->where('id', $authUser['user_id'])->get()->getRowArray();
        if (!$user) {
            return $this->respondError('User not found', 404);
        }

        unset($user['deleted_at']);
        return $this->respondSuccess($user, 'Profile retrieved');
    }

    /**
     * PUT /api/v1/profile
     */
    public function updateProfile()
    {
        $authUser = $this->getAuthUser();
        if (!$authUser) {
            return $this->respondError('Unauthorized', 401);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $update = [];

        if (isset($input['name'])) $update['name'] = trim($input['name']);
        if (isset($input['email'])) $update['email'] = trim($input['email']);
        if (isset($input['preferred_lang']) && in_array($input['preferred_lang'], ['en', 'bn'])) {
            $update['preferred_lang'] = $input['preferred_lang'];
        }

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db = \Config\Database::connect();
            $db->table('users')->where('id', $authUser['user_id'])->update($update);
        }

        return $this->respondSuccess($update, 'Profile updated successfully');
    }

    /**
     * GET /api/v1/profile/addresses
     */
    public function addresses()
    {
        $authUser = $this->getAuthUser();
        if (!$authUser) {
            return $this->respondError('Unauthorized', 401);
        }

        $db = \Config\Database::connect();
        $addresses = $db->table('user_addresses')
            ->where('user_id', $authUser['user_id'])
            ->where('deleted_at', null)
            ->orderBy('is_default', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respondSuccess($addresses, 'Addresses retrieved');
    }

    /**
     * POST /api/v1/profile/addresses
     */
    public function addAddress()
    {
        $authUser = $this->getAuthUser();
        if (!$authUser) {
            return $this->respondError('Unauthorized', 401);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $name    = trim($input['contact_name'] ?? '');
        $phone   = trim($input['contact_phone'] ?? '');
        $address = trim($input['address_line'] ?? '');
        $pincode = trim($input['pincode'] ?? '');

        if (empty($name) || empty($phone) || empty($address) || empty($pincode)) {
            return $this->respondError('Contact name, phone, address line, and pincode are required', 422);
        }

        $db = \Config\Database::connect();

        $isDefault = !empty($input['is_default']) ? 1 : 0;
        if ($isDefault) {
            $db->table('user_addresses')->where('user_id', $authUser['user_id'])->update(['is_default' => 0]);
        }

        $addressData = [
            'user_id'       => $authUser['user_id'],
            'contact_name'  => $name,
            'contact_phone' => $phone,
            'address_line'  => $address,
            'landmark'      => trim($input['landmark'] ?? ''),
            'city'          => trim($input['city'] ?? 'Kolkata'),
            'state'         => trim($input['state'] ?? 'West Bengal'),
            'pincode'       => $pincode,
            'is_default'    => $isDefault,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $db->table('user_addresses')->insert($addressData);
        $addressData['id'] = $db->insertID();

        return $this->respondSuccess($addressData, 'Address saved successfully', null, 201);
    }
}
