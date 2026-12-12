<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminSettingsController extends BaseApiController
{
    /**
     * POST /api/v1/admin/settings
     */
    public function updateSettings()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        if (empty($input)) {
            return $this->respondError('No settings provided', 400);
        }

        $db = \Config\Database::connect();
        foreach ($input as $key => $val) {
            $db->table('app_settings')->where('setting_key', $key)->update([
                'setting_value' => is_bool($val) ? ($val ? '1' : '0') : (string)$val,
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        }

        return $this->respondSuccess($input, 'Settings updated successfully');
    }

    /**
     * GET /api/v1/admin/pincodes
     */
    public function listPincodes()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('pincodes')->orderBy('pincode', 'ASC')->get()->getResultArray();

        return $this->respondSuccess($rows, 'Pincodes loaded successfully');
    }

    /**
     * POST /api/v1/admin/pincodes
     */
    public function createPincode()
    {
        $input      = $this->request->getJSON(true) ?? $this->request->getPost();
        $pincode    = trim((string)($input['pincode'] ?? ''));
        $areaNameEn = trim((string)($input['area_name_en'] ?? $input['area_name'] ?? ''));
        $areaNameBn = trim((string)($input['area_name_bn'] ?? ''));

        if (!preg_match('/^\d{6}$/', $pincode) || $areaNameEn === '') {
            return $this->respondError('Valid 6-digit pincode and English area name are required', 422);
        }

        if ($areaNameBn === '') {
            $areaNameBn = $areaNameEn;
        }

        $deliveryCharge = isset($input['delivery_charge']) && $input['delivery_charge'] !== ''
            ? (float)$input['delivery_charge']
            : 0.00;
        $minOrderFree = isset($input['min_order_free_delivery']) && $input['min_order_free_delivery'] !== ''
            ? (float)$input['min_order_free_delivery']
            : 999.00;

        if ($deliveryCharge < 0 || $minOrderFree < 0) {
            return $this->respondError('Delivery amount and minimum order threshold cannot be negative', 422);
        }

        $daysMin = max(1, (int)($input['estimated_days_min'] ?? 2));
        $daysMax = max($daysMin, (int)($input['estimated_days_max'] ?? 3));

        $db = \Config\Database::connect();
        $exists = $db->table('pincodes')->where('pincode', $pincode)->get()->getRowArray();
        if ($exists) {
            return $this->respondError('Pincode already exists', 409);
        }

        $now = date('Y-m-d H:i:s');
        $data = [
            'pincode'                 => $pincode,
            'area_name_en'            => $areaNameEn,
            'area_name_bn'            => $areaNameBn,
            'city'                    => trim((string)($input['city'] ?? 'Kolkata')) ?: 'Kolkata',
            'delivery_charge'         => round($deliveryCharge, 2),
            'min_order_free_delivery' => round($minOrderFree, 2),
            'estimated_days_min'      => $daysMin,
            'estimated_days_max'      => $daysMax,
            'is_active'               => isset($input['is_active']) ? ((int)$input['is_active'] ? 1 : 0) : 1,
            'created_at'              => $now,
            'updated_at'              => $now,
        ];

        $db->table('pincodes')->insert($data);
        $data['id'] = $db->insertID();

        return $this->respondSuccess($data, 'Pincode added successfully', null, 201);
    }

    /**
     * PUT /api/v1/admin/pincodes/:id
     */
    public function updatePincode($id = null)
    {
        if (!$id) {
            return $this->respondError('Pincode ID required', 400);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $pin = $db->table('pincodes')->where('id', (int)$id)->get()->getRowArray();
        if (!$pin) {
            return $this->respondError('Pincode not found', 404);
        }

        $update = [];

        if (isset($input['pincode'])) {
            $newPin = trim((string)$input['pincode']);
            if (!preg_match('/^\d{6}$/', $newPin)) {
                return $this->respondError('Valid 6-digit pincode is required', 422);
            }
            if ($newPin !== $pin['pincode']) {
                $duplicate = $db->table('pincodes')
                    ->where('pincode', $newPin)
                    ->where('id !=', (int)$id)
                    ->get()
                    ->getRowArray();
                if ($duplicate) {
                    return $this->respondError('Another entry with this pincode already exists', 409);
                }
            }
            $update['pincode'] = $newPin;
        }

        if (isset($input['area_name_en']) || isset($input['area_name'])) {
            $areaEn = trim((string)($input['area_name_en'] ?? $input['area_name']));
            if ($areaEn === '') {
                return $this->respondError('English area name cannot be empty', 422);
            }
            $update['area_name_en'] = $areaEn;
        }

        if (isset($input['area_name_bn'])) {
            $areaBn = trim((string)$input['area_name_bn']);
            $update['area_name_bn'] = $areaBn !== '' ? $areaBn : ($update['area_name_en'] ?? $pin['area_name_en']);
        }

        if (isset($input['city'])) {
            $update['city'] = trim((string)$input['city']) ?: 'Kolkata';
        }

        if (isset($input['delivery_charge'])) {
            $charge = (float)$input['delivery_charge'];
            if ($charge < 0) {
                return $this->respondError('Delivery amount cannot be negative', 422);
            }
            $update['delivery_charge'] = round($charge, 2);
        }

        if (isset($input['min_order_free_delivery'])) {
            $threshold = (float)$input['min_order_free_delivery'];
            if ($threshold < 0) {
                return $this->respondError('Minimum order threshold cannot be negative', 422);
            }
            $update['min_order_free_delivery'] = round($threshold, 2);
        }

        if (isset($input['estimated_days_min'])) {
            $update['estimated_days_min'] = max(1, (int)$input['estimated_days_min']);
        }

        if (isset($input['estimated_days_max'])) {
            $minDays = $update['estimated_days_min'] ?? (int)$pin['estimated_days_min'];
            $update['estimated_days_max'] = max($minDays, (int)$input['estimated_days_max']);
        }

        if (isset($input['is_active'])) {
            $update['is_active'] = (int)$input['is_active'] ? 1 : 0;
        }

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('pincodes')->where('id', (int)$id)->update($update);
        }

        $updatedRow = $db->table('pincodes')->where('id', (int)$id)->get()->getRowArray();

        return $this->respondSuccess($updatedRow, 'Pincode updated successfully');
    }

    /**
     * DELETE /api/v1/admin/pincodes/:id
     */
    public function deletePincode($id = null)
    {
        if (!$id) {
            return $this->respondError('Pincode ID required', 400);
        }

        $db = \Config\Database::connect();
        $pin = $db->table('pincodes')->where('id', (int)$id)->get()->getRowArray();
        if (!$pin) {
            return $this->respondError('Pincode not found', 404);
        }

        $db->table('pincodes')->where('id', (int)$id)->delete();

        return $this->respondSuccess(['id' => (int)$id], 'Pincode deleted successfully');
    }

    /**
     * POST /api/v1/admin/pincodes/bulk-delivery
     * Updates delivery charge (and optional free threshold / active status) across multiple pincodes.
     */
    public function bulkUpdateDelivery()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $ids = array_values(array_filter(array_map('intval', $input['ids'] ?? [])));

        if (empty($ids)) {
            return $this->respondError('Select at least one pincode to update', 422);
        }

        $update = [];
        if (isset($input['delivery_charge']) && $input['delivery_charge'] !== '') {
            $charge = (float)$input['delivery_charge'];
            if ($charge < 0) {
                return $this->respondError('Delivery amount cannot be negative', 422);
            }
            $update['delivery_charge'] = round($charge, 2);
        }

        if (isset($input['min_order_free_delivery']) && $input['min_order_free_delivery'] !== '') {
            $threshold = (float)$input['min_order_free_delivery'];
            if ($threshold < 0) {
                return $this->respondError('Minimum order threshold cannot be negative', 422);
            }
            $update['min_order_free_delivery'] = round($threshold, 2);
        }

        if (isset($input['is_active']) && $input['is_active'] !== '' && $input['is_active'] !== null) {
            $update['is_active'] = (int)$input['is_active'] ? 1 : 0;
        }

        if (empty($update)) {
            return $this->respondError('No fields provided for bulk update', 422);
        }

        $update['updated_at'] = date('Y-m-d H:i:s');

        $db = \Config\Database::connect();
        $db->table('pincodes')->whereIn('id', $ids)->update($update);

        return $this->respondSuccess([
            'updated_count' => count($ids),
            'changes'       => $update,
        ], 'Delivery fees updated for selected pincodes');
    }
}
