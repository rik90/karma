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
     * POST /api/v1/admin/pincodes
     */
    public function createPincode()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $pincode = trim($input['pincode'] ?? '');
        $area    = trim($input['area_name'] ?? '');

        if (empty($pincode) || strlen($pincode) !== 6 || empty($area)) {
            return $this->respondError('Valid 6-digit pincode and area name required', 422);
        }

        $db = \Config\Database::connect();
        $exists = $db->table('pincodes')->where('pincode', $pincode)->get()->getRowArray();
        if ($exists) {
            return $this->respondError('Pincode already exists', 409);
        }

        $data = [
            'pincode'            => $pincode,
            'area_name'          => $area,
            'city'               => trim($input['city'] ?? 'Kolkata'),
            'state'              => trim($input['state'] ?? 'West Bengal'),
            'is_serviceable'     => !empty($input['is_serviceable']) ? 1 : 1,
            'estimated_days_min' => (int)($input['estimated_days_min'] ?? 2),
            'estimated_days_max' => (int)($input['estimated_days_max'] ?? 3),
            'cod_available'      => !empty($input['cod_available']) ? 1 : 1,
            'created_at'         => date('Y-m-d H:i:s'),
            'updated_at'         => date('Y-m-d H:i:s'),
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
        if (!$id) return $this->respondError('Pincode ID required', 400);

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $db = \Config\Database::connect();

        $pin = $db->table('pincodes')->where('id', (int)$id)->get()->getRowArray();
        if (!$pin) return $this->respondError('Pincode not found', 404);

        $update = [];
        $fields = ['area_name', 'city', 'state', 'is_serviceable', 'estimated_days_min', 'estimated_days_max', 'cod_available'];
        foreach ($fields as $f) {
            if (isset($input[$f])) $update[$f] = $input[$f];
        }

        if (!empty($update)) {
            $update['updated_at'] = date('Y-m-d H:i:s');
            $db->table('pincodes')->where('id', (int)$id)->update($update);
        }

        return $this->respondSuccess($update, 'Pincode updated successfully');
    }
}
