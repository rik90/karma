<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;
use App\Libraries\JwtHelper;

class AdminAuthController extends BaseApiController
{
    /**
     * POST /api/v1/admin/auth/login
     */
    public function login()
    {
        $email    = trim($this->request->getPost('email') ?? $this->request->getVar('email') ?? '');
        $password = trim($this->request->getPost('password') ?? $this->request->getVar('password') ?? '');

        if (empty($email) || empty($password)) {
            return $this->respondError('Email and password are required', 400);
        }

        $db = \Config\Database::connect();
        $admin = $db->table('admins')
            ->where('email', $email)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->get()
            ->getRowArray();

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            return $this->respondError('Invalid email or password', 401);
        }

        // Update login timestamp
        $db->table('admins')->where('id', $admin['id'])->update(['last_login_at' => date('Y-m-d H:i:s')]);

        // Generate JWT token (24 hours)
        $tokenPayload = [
            'admin_id' => (int)$admin['id'],
            'email'    => $admin['email'],
            'name'     => $admin['name'],
            'role'     => $admin['role']
        ];
        $accessToken = JwtHelper::generate($tokenPayload, 86400);

        // Also save to session for web admin panel
        session()->set([
            'admin_id'    => $admin['id'],
            'admin_name'  => $admin['name'],
            'admin_email' => $admin['email'],
            'admin_role'  => $admin['role'],
            'is_admin'    => true
        ]);

        return $this->respondSuccess([
            'access_token' => $accessToken,
            'token_type'   => 'Bearer',
            'expires_in'   => 86400,
            'admin'        => [
                'id'         => (int)$admin['id'],
                'name'       => $admin['name'],
                'email'      => $admin['email'],
                'role'       => $admin['role'],
                'avatar_url' => $admin['avatar_url']
            ]
        ], 'Admin login successful');
    }

    /**
     * GET /api/v1/admin/auth/me
     */
    public function me()
    {
        $authAdmin = $this->getAuthAdmin();
        if (!$authAdmin) {
            $session = session();
            if ($session->get('admin_id')) {
                $authAdmin = [
                    'admin_id' => $session->get('admin_id'),
                    'name'     => $session->get('admin_name'),
                    'email'    => $session->get('admin_email'),
                    'role'     => $session->get('admin_role'),
                ];
            } else {
                return $this->respondError('Unauthorized admin access', 401);
            }
        }

        $db = \Config\Database::connect();
        $admin = $db->table('admins')->where('id', $authAdmin['admin_id'])->get()->getRowArray();
        if (!$admin) {
            return $this->respondError('Admin user not found', 404);
        }

        unset($admin['password_hash']);
        return $this->respondSuccess($admin, 'Admin profile retrieved');
    }

    /**
     * GET /api/v1/admin/users/admins
     */
    public function listAdmins()
    {
        $db = \Config\Database::connect();
        $admins = $db->table('admins')
            ->select('id, name, email, role, phone, is_active, last_login_at, created_at')
            ->where('deleted_at', null)
            ->get()
            ->getResultArray();

        return $this->respondSuccess($admins, 'Admin users retrieved');
    }
}
