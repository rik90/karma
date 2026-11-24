<?php

namespace App\Controllers\Api\V1\Admin;

use App\Controllers\Api\BaseApiController;

class AdminMediaController extends BaseApiController
{
    /**
     * POST /api/v1/admin/media/upload
     */
    public function upload()
    {
        $file = $this->request->getFile('file');
        if (!$file || !$file->isValid()) {
            return $this->respondError('No valid file uploaded', 400);
        }

        $folder = $this->request->getPost('folder') ?? 'general';
        $uploadDir = FCPATH . "uploads/{$folder}/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        $url = base_url("uploads/{$folder}/{$newName}");

        return $this->respondSuccess([
            'url'               => $url,
            'original_filename' => $file->getClientName(),
            'mime_type'         => $file->getClientMimeType(),
            'size_bytes'        => $file->getSize(),
        ], 'File uploaded successfully');
    }
}
