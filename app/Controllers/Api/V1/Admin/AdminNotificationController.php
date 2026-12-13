<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminNotificationController extends BaseApiController
{
    /**
     * GET /api/v1/admin/notifications
     */
    public function index()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('notifications')->orderBy('id', 'DESC')->get()->getResultArray();

        return $this->respondSuccess($rows, 'Notifications loaded');
    }

    /**
     * POST /api/v1/admin/notifications
     */
    public function create()
    {
        $input     = $this->request->getJSON(true) ?? $this->request->getPost();
        $titleEn   = trim((string)($input['title_en'] ?? ''));
        $titleBn   = trim((string)($input['title_bn'] ?? ''));
        $messageEn = trim((string)($input['message_en'] ?? ''));
        $messageBn = trim((string)($input['message_bn'] ?? ''));

        if ($titleEn === '' || $messageEn === '') {
            return $this->respondError('English title and message are required', 422);
        }

        $now = date('Y-m-d H:i:s');
        $data = [
            'user_id'           => null,
            'title_en'          => $titleEn,
            'title_bn'          => $titleBn !== '' ? $titleBn : $titleEn,
            'message_en'        => $messageEn,
            'message_bn'        => $messageBn !== '' ? $messageBn : $messageEn,
            'notification_type' => trim((string)($input['notification_type'] ?? 'announcement')) ?: 'announcement',
            'action_route'      => trim((string)($input['action_route'] ?? '')) ?: null,
            'is_read'           => 0,
            'sent_at'           => $now,
            'created_at'        => $now,
        ];

        $db = \Config\Database::connect();
        $db->table('notifications')->insert($data);
        $data['id'] = $db->insertID();

        return $this->respondSuccess($data, 'Broadcast notification sent successfully', null, 201);
    }

    /**
     * DELETE /api/v1/admin/notifications/:id
     */
    public function delete($id = null)
    {
        if (!$id) {
            return $this->respondError('Notification ID required', 400);
        }

        $db = \Config\Database::connect();
        $db->table('notifications')->where('id', (int)$id)->delete();

        return $this->respondSuccess(['id' => (int)$id], 'Notification deleted');
    }
}
