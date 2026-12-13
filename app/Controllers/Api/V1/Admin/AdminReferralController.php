<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminReferralController extends BaseApiController
{
    /**
     * GET /api/v1/admin/referrals
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('referral_codes')->orderBy('id', 'DESC')->get()->getResultArray();

        return $this->respondSuccess($rows, 'Referral codes loaded successfully');
    }

    /**
     * POST /api/v1/admin/referrals
     */
    public function create()
    {
        $input     = $this->request->getJSON(true) ?? $this->request->getPost();
        $code      = strtoupper(preg_replace('/\s+/', '', trim((string)($input['code'] ?? ''))));
        $ownerName = trim((string)($input['owner_name'] ?? ''));

        if ($code === '' || strlen($code) < 3 || strlen($code) > 20 || $ownerName === '') {
            return $this->respondError('Valid referral code (3-20 chars) and owner/purohit name are required', 422);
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

        $db = \Config\Database::connect();
        $exists = $db->table('referral_codes')->where('code', $code)->get()->getRowArray();
        if ($exists) {
            return $this->respondError('Referral code already exists', 409);
        }

        $now = date('Y-m-d H:i:s');
        $data = [
            'code'                    => $code,
            'owner_name'              => $ownerName,
            'owner_phone'             => trim((string)($input['owner_phone'] ?? '')) ?: null,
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
            'is_active'               => isset($input['is_active']) ? ((int)$input['is_active'] ? 1 : 0) : 1,
            'created_at'              => $now,
            'updated_at'              => $now,
        ];

        $db->table('referral_codes')->insert($data);
        $data['id'] = $db->insertID();

        return $this->respondSuccess($data, 'Referral code created successfully', null, 201);
    }

    /**
     * PUT /api/v1/admin/referrals/:id
     */
    public function update($id = null)
    {
        if (!$id) {
            return $this->respondError('Referral ID required', 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $existing = $db->table('referral_codes')->where('id', (int)$id)->get()->getRowArray();
        if (!$existing) {
            return $this->respondError('Referral code not found', 404);
        }

        $update = [];

        if (isset($input['code'])) {
            $newCode = strtoupper(preg_replace('/\s+/', '', trim((string)$input['code'])));
            if ($newCode === '' || strlen($newCode) < 3 || strlen($newCode) > 20) {
                return $this->respondError('Valid referral code (3-20 chars) is required', 422);
            }
            if ($newCode !== $existing['code']) {
                $dup = $db->table('referral_codes')->where('code', $newCode)->where('id !=', (int)$id)->get()->getRowArray();
                if ($dup) {
                    return $this->respondError('Another referral entry already uses this code', 409);
                }
            }
            $update['code'] = $newCode;
        }

        if (isset($input['owner_name'])) {
            $owner = trim((string)$input['owner_name']);
            if ($owner === '') {
                return $this->respondError('Owner/Purohit name cannot be empty', 422);
            }
            $update['owner_name'] = $owner;
        }

        if (isset($input['owner_phone'])) {
            $update['owner_phone'] = trim((string)$input['owner_phone']) ?: null;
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

        return $this->respondSuccess($row, 'Referral code updated successfully');
    }

    /**
     * DELETE /api/v1/admin/referrals/:id
     */
    public function delete($id = null)
    {
        if (!$id) {
            return $this->respondError('Referral ID required', 400);
        }

        $db = \Config\Database::connect();
        $row = $db->table('referral_codes')->where('id', (int)$id)->get()->getRowArray();
        if (!$row) {
            return $this->respondError('Referral code not found', 404);
        }

        $db->table('referral_codes')->where('id', (int)$id)->delete();

        return $this->respondSuccess(['id' => (int)$id], 'Referral code deleted successfully');
    }
}
