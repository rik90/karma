<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminReferralController extends BaseApiController
{
    private function generateUniqueCode($db, string $ownerName): string
    {
        $clean = strtoupper(preg_replace('/[^A-Z]/i', '', $ownerName));
        $prefix = str_pad(substr($clean, 0, 3), 3, 'B');

        for ($i = 0; $i < 15; $i++) {
            $candidate = $prefix . str_pad((string)mt_rand(100, 999), 3, '0', STR_PAD_LEFT);
            $dup = $db->table('referral_codes')->where('code', $candidate)->get()->getRowArray();
            if (!$dup) {
                return $candidate;
            }
        }
        return 'BRM' . strtoupper(substr(uniqid(), -3));
    }

    /**
     * GET /api/v1/admin/referrals
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('referral_codes')->orderBy('id', 'DESC')->get()->getResultArray();

        return $this->respondSuccess($rows, 'Brahman accounts loaded successfully');
    }

    /**
     * POST /api/v1/admin/referrals
     */
    public function create()
    {
        $input     = $this->request->getJSON(true) ?? $this->request->getPost();
        $ownerName = trim((string)($input['owner_name'] ?? ''));

        if ($ownerName === '') {
            return $this->respondError('Brahman / Account holder name is required', 422);
        }

        $db = \Config\Database::connect();
        $code = strtoupper(preg_replace('/\s+/', '', trim((string)($input['code'] ?? ''))));
        if ($code === '') {
            $code = $this->generateUniqueCode($db, $ownerName);
        } elseif (strlen($code) < 3 || strlen($code) > 20) {
            return $this->respondError('Affiliate/Referral code must be 3-20 characters', 422);
        }

        $discountType  = in_array($input['discount_type'] ?? '', ['fixed', 'percentage'], true) ? $input['discount_type'] : 'percentage';
        $discountValue = (float)($input['discount_value'] ?? 0);
        $minOrder      = (float)($input['min_order_amount'] ?? 0);
        $maxDiscount   = isset($input['max_discount_amount']) && $input['max_discount_amount'] !== '' ? (float)$input['max_discount_amount'] : null;
        $commissionPct = (float)($input['commission_percent'] ?? 0);
        $ownerType     = in_array($input['owner_type'] ?? '', ['purohit', 'partner', 'promo'], true) ? $input['owner_type'] : 'purohit';

        if ($discountValue < 0 || $minOrder < 0 || $commissionPct < 0 || ($maxDiscount !== null && $maxDiscount < 0)) {
            return $this->respondError('Amounts and percentages cannot be negative', 422);
        }
        if ($discountType === 'percentage' && $discountValue > 100) {
            return $this->respondError('Percentage discount cannot exceed 100%', 422);
        }

        $exists = $db->table('referral_codes')->where('code', $code)->get()->getRowArray();
        if ($exists) {
            return $this->respondError('This affiliate code is already assigned to another account', 409);
        }

        $now = date('Y-m-d H:i:s');
        $data = [
            'code'                    => $code,
            'owner_name'              => $ownerName,
            'owner_phone'             => trim((string)($input['owner_phone'] ?? '')) ?: null,
            'owner_email'             => trim((string)($input['owner_email'] ?? '')) ?: null,
            'owner_address'           => trim((string)($input['owner_address'] ?? '')) ?: null,
            'owner_type'              => $ownerType,
            'upi_or_bank'             => trim((string)($input['upi_or_bank'] ?? '')) ?: null,
            'bank_account_holder'     => trim((string)($input['bank_account_holder'] ?? '')) ?: null,
            'bank_name'               => trim((string)($input['bank_name'] ?? '')) ?: null,
            'bank_account_number'     => trim((string)($input['bank_account_number'] ?? '')) ?: null,
            'bank_ifsc'               => strtoupper(trim((string)($input['bank_ifsc'] ?? ''))) ?: null,
            'discount_type'           => $discountType,
            'discount_value'          => round($discountValue, 2),
            'min_order_amount'        => round($minOrder, 2),
            'max_discount_amount'     => $maxDiscount !== null ? round($maxDiscount, 2) : null,
            'commission_percent'      => round($commissionPct, 2),
            'used_count'              => 0,
            'total_sales_generated'   => 0.00,
            'total_commission_earned' => 0.00,
            'total_commission_paid'   => 0.00,
            'is_active'               => isset($input['is_active']) ? ((int)$input['is_active'] ? 1 : 0) : 1,
            'created_at'              => $now,
            'updated_at'              => $now,
        ];

        $db->table('referral_codes')->insert($data);
        $data['id'] = $db->insertID();

        return $this->respondSuccess($data, 'Brahman account created successfully', null, 201);
    }

    /**
     * PUT /api/v1/admin/referrals/:id
     */
    public function update($id = null)
    {
        if (!$id) {
            return $this->respondError('Account ID required', 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $existing = $db->table('referral_codes')->where('id', (int)$id)->get()->getRowArray();
        if (!$existing) {
            return $this->respondError('Brahman account not found', 404);
        }

        $update = [];

        if (isset($input['code'])) {
            $newCode = strtoupper(preg_replace('/\s+/', '', trim((string)$input['code'])));
            if ($newCode === '' || strlen($newCode) < 3 || strlen($newCode) > 20) {
                return $this->respondError('Valid code (3-20 chars) is required', 422);
            }
            if ($newCode !== $existing['code']) {
                $dup = $db->table('referral_codes')->where('code', $newCode)->where('id !=', (int)$id)->get()->getRowArray();
                if ($dup) {
                    return $this->respondError('Another account already uses this code', 409);
                }
            }
            $update['code'] = $newCode;
        }

        if (isset($input['owner_name'])) {
            $owner = trim((string)$input['owner_name']);
            if ($owner === '') {
                return $this->respondError('Brahman / Owner name cannot be empty', 422);
            }
            $update['owner_name'] = $owner;
        }

        if (isset($input['owner_phone'])) {
            $update['owner_phone'] = trim((string)$input['owner_phone']) ?: null;
        }
        if (isset($input['owner_email'])) {
            $update['owner_email'] = trim((string)$input['owner_email']) ?: null;
        }
        if (isset($input['owner_address'])) {
            $update['owner_address'] = trim((string)$input['owner_address']) ?: null;
        }
        if (isset($input['owner_type']) && in_array($input['owner_type'], ['purohit', 'partner', 'promo'], true)) {
            $update['owner_type'] = $input['owner_type'];
        }
        if (isset($input['upi_or_bank'])) {
            $update['upi_or_bank'] = trim((string)$input['upi_or_bank']) ?: null;
        }
        if (isset($input['bank_account_holder'])) {
            $update['bank_account_holder'] = trim((string)$input['bank_account_holder']) ?: null;
        }
        if (isset($input['bank_name'])) {
            $update['bank_name'] = trim((string)$input['bank_name']) ?: null;
        }
        if (isset($input['bank_account_number'])) {
            $update['bank_account_number'] = trim((string)$input['bank_account_number']) ?: null;
        }
        if (isset($input['bank_ifsc'])) {
            $update['bank_ifsc'] = strtoupper(trim((string)$input['bank_ifsc'])) ?: null;
        }
        if (isset($input['discount_type']) && in_array($input['discount_type'], ['fixed', 'percentage'], true)) {
            $update['discount_type'] = $input['discount_type'];
        }
        if (isset($input['discount_value'])) {
            $val = (float)$input['discount_value'];
            $type = $update['discount_type'] ?? $existing['discount_type'];
            if ($val < 0 || ($type === 'percentage' && $val > 100)) {
                return $this->respondError('Invalid discount value', 422);
            }
            $update['discount_value'] = round($val, 2);
        }
        if (isset($input['min_order_amount'])) {
            $update['min_order_amount'] = max(0.0, round((float)$input['min_order_amount'], 2));
        }
        if (array_key_exists('max_discount_amount', $input)) {
            $update['max_discount_amount'] = ($input['max_discount_amount'] !== '' && $input['max_discount_amount'] !== null)
                ? max(0.0, round((float)$input['max_discount_amount'], 2))
                : null;
        }
        if (isset($input['commission_percent'])) {
            $update['commission_percent'] = max(0.0, round((float)$input['commission_percent'], 2));
        }
        if (isset($input['is_active'])) {
            $update['is_active'] = (int)$input['is_active'] ? 1 : 0;
        }

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('referral_codes')->where('id', (int)$id)->update($update);
        }

        $row = $db->table('referral_codes')->where('id', (int)$id)->get()->getRowArray();

        return $this->respondSuccess($row, 'Brahman account updated successfully');
    }

    /**
     * GET /api/v1/admin/referrals/:id/payouts
     * Returns payout history and orders associated with this Brahman's referral code
     */
    public function payouts($id = null)
    {
        if (!$id) {
            return $this->respondError('Account ID required', 400);
        }

        $db = \Config\Database::connect();
        $account = $db->table('referral_codes')->where('id', (int)$id)->get()->getRowArray();
        if (!$account) {
            return $this->respondError('Brahman account not found', 404);
        }

        $payouts = $db->table('purohit_payouts')
            ->where('referral_code_id', (int)$id)
            ->orderBy('paid_at', 'DESC')
            ->get()
            ->getResultArray();

        $orders = $db->table('orders')
            ->select('id, order_number, customer_name, subtotal, grand_total, referral_commission_amount, order_status, created_at')
            ->where('referral_code_id', (int)$id)
            ->orderBy('id', 'DESC')
            ->limit(25)
            ->get()
            ->getResultArray();

        return $this->respondSuccess([
            'account' => $account,
            'payouts' => $payouts,
            'orders'  => $orders,
        ], 'Payout history loaded');
    }

    /**
     * POST /api/v1/admin/referrals/:id/payout
     * Record a commission payout settlement to the Brahman's bank/UPI account
     */
    public function recordPayout($id = null)
    {
        if (!$id) {
            return $this->respondError('Account ID required', 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $amount = round((float)($input['amount'] ?? 0), 2);
        $mode   = in_array($input['payout_mode'] ?? '', ['bank_transfer', 'upi', 'razorpay_payout', 'cash'], true)
            ? $input['payout_mode']
            : 'bank_transfer';
        $refNo  = trim((string)($input['reference_no'] ?? ''));
        $notes  = trim((string)($input['notes'] ?? ''));

        if ($amount <= 0) {
            return $this->respondError('Payout amount must be greater than 0', 422);
        }

        $db = \Config\Database::connect();
        $account = $db->table('referral_codes')->where('id', (int)$id)->get()->getRowArray();
        if (!$account) {
            return $this->respondError('Brahman account not found', 404);
        }

        $earned  = (float)($account['total_commission_earned'] ?? 0);
        $paid    = (float)($account['total_commission_paid'] ?? 0);
        $pending = round(max(0.0, $earned - $paid), 2);

        if ($amount > $pending + 0.01) {
            return $this->respondError("Payout amount (Rs. {$amount}) exceeds pending payable balance (Rs. {$pending})", 422);
        }

        $bankParts = [];
        if (!empty($account['bank_account_holder'])) $bankParts[] = $account['bank_account_holder'];
        if (!empty($account['bank_name'])) $bankParts[] = $account['bank_name'];
        if (!empty($account['bank_account_number'])) $bankParts[] = 'A/C ' . $account['bank_account_number'];
        if (!empty($account['bank_ifsc'])) $bankParts[] = 'IFSC ' . $account['bank_ifsc'];
        if (!empty($account['upi_or_bank'])) $bankParts[] = 'UPI ' . $account['upi_or_bank'];

        $now = date('Y-m-d H:i:s');
        $db->transStart();

        $db->table('purohit_payouts')->insert([
            'referral_code_id' => (int)$id,
            'amount'           => $amount,
            'payout_mode'      => $mode,
            'reference_no'     => $refNo ?: null,
            'bank_snapshot'    => implode(' | ', $bankParts) ?: null,
            'notes'            => $notes ?: null,
            'paid_by_admin_id' => session('admin_id') ?: null,
            'paid_at'          => $now,
            'created_at'       => $now,
        ]);

        $newPaid = round($paid + $amount, 2);
        $db->table('referral_codes')
            ->where('id', (int)$id)
            ->update([
                'total_commission_paid' => $newPaid,
                'updated_at'            => $now,
            ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->respondError('Failed to record payout', 500);
        }

        return $this->respondSuccess([
            'referral_code_id'      => (int)$id,
            'amount_paid'           => $amount,
            'total_commission_paid' => $newPaid,
            'pending_payout'        => round(max(0.0, $earned - $newPaid), 2),
        ], 'Brahman payout recorded successfully', null, 201);
    }

    /**
     * DELETE /api/v1/admin/referrals/:id
     */
    public function delete($id = null)
    {
        if (!$id) {
            return $this->respondError('Account ID required', 400);
        }

        $db = \Config\Database::connect();
        $row = $db->table('referral_codes')->where('id', (int)$id)->get()->getRowArray();
        if (!$row) {
            return $this->respondError('Brahman account not found', 404);
        }

        $db->table('referral_codes')->where('id', (int)$id)->delete();

        return $this->respondSuccess(['id' => (int)$id], 'Brahman account deleted successfully');
    }
}
