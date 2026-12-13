<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;

class NotificationController extends BaseApiController
{
    /**
     * GET /api/v1/notifications
     * Returns public broadcast notifications for the mobile app Notification tab.
     */
    public function index()
    {
        $lang = $this->getLanguage();
        $db = \Config\Database::connect();

        $rows = $db->table('notifications')
            ->where('user_id', null)
            ->orderBy('sent_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(30)
            ->get()
            ->getResultArray();

        $rows = $this->formatBilingualRows($rows, ['title', 'message'], $lang);

        return $this->respondSuccess($rows, 'Notifications loaded successfully');
    }
}
