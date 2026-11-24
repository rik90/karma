<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class SettingsController extends BaseApiController
{
    /**
     * GET /api/v1/settings/public
     * Returns global client settings (delivery SLA, free delivery minimum, support phone, etc.)
     */
    public function getPublicSettings()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();
        $rows = $db->table('app_settings')->where('is_public', 1)->get()->getResultArray();

        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        // Resolve delivery SLA based on requested language
        $slaText = ($lang === 'bn')
            ? ($settings['delivery_sla_bn'] ?? $settings['delivery_sla_en'] ?? '')
            : ($settings['delivery_sla_en'] ?? $settings['delivery_sla_bn'] ?? '');

        $data = [
            'delivery_sla'            => $slaText,
            'delivery_sla_en'         => $settings['delivery_sla_en'] ?? '',
            'delivery_sla_bn'         => $settings['delivery_sla_bn'] ?? '',
            'min_order_free_delivery' => (float)($settings['min_order_free_delivery'] ?? 999.00),
            'base_delivery_fee'       => (float)($settings['base_delivery_fee'] ?? 49.00),
            'support_phone'           => $settings['support_phone'] ?? '+91 98300 12345',
            'support_whatsapp'        => $settings['support_whatsapp'] ?? '+91 98300 12345',
            'maintenance_mode'        => ($settings['maintenance_mode'] ?? '0') === '1',
        ];

        return $this->respondSuccess($data, 'Public settings retrieved');
    }

    /**
     * GET /api/v1/pincodes/check/:pincode
     * Checks serviceability of pincode and returns delivery fee & ETA
     */
    public function checkPincode($pincode = null)
    {
        if (!$pincode) {
            return $this->respondError('Pincode is required', 400);
        }

        $lang = $this->getLanguage();
        $db = \Config\Database::connect();
        $row = $db->table('pincodes')
            ->where('pincode', trim($pincode))
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (!$row) {
            $msg = ($lang === 'bn')
                ? 'দুঃখিত, এই পিনকোডে আপাতত আমাদের ডেলিভারি সার্ভিস উপলব্ধ নেই।'
                : 'Sorry, we currently do not deliver to this pincode.';
            return $this->respondSuccess([
                'serviceable' => false,
                'pincode'     => $pincode,
                'message'     => $msg,
            ], $msg);
        }

        $areaName = ($lang === 'bn') ? $row['area_name_bn'] : $row['area_name_en'];
        $etaMessage = ($lang === 'bn')
            ? "আমরা {$row['estimated_days_min']} থেকে {$row['estimated_days_max']} দিনের মধ্যে ডেলিভারি করব।"
            : "Estimated delivery within {$row['estimated_days_min']} to {$row['estimated_days_max']} days.";

        return $this->respondSuccess([
            'serviceable'             => true,
            'pincode'                 => $row['pincode'],
            'area_name'               => $areaName,
            'area_name_en'            => $row['area_name_en'],
            'area_name_bn'            => $row['area_name_bn'],
            'city'                    => $row['city'],
            'delivery_charge'         => (float)$row['delivery_charge'],
            'min_order_free_delivery' => (float)$row['min_order_free_delivery'],
            'estimated_days_min'      => (int)$row['estimated_days_min'],
            'estimated_days_max'      => (int)$row['estimated_days_max'],
            'eta_message'             => $etaMessage,
        ], 'Pincode is serviceable');
    }
}
