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

        $ext = strtolower($file->getExtension() ?: pathinfo($file->getClientName(), PATHINFO_EXTENSION));
        if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'], true)) {
            return $this->respondError('Only PNG, JPG, WEBP, GIF or SVG images are allowed', 422);
        }

        $rawFolder = trim((string)($this->request->getPost('folder') ?? 'general'));
        $folder = preg_replace('/[^a-zA-Z0-9_-]/', '', $rawFolder) ?: 'general';
        $uploadDir = FCPATH . "uploads/{$folder}/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        $relativePath = "/uploads/{$folder}/{$newName}";
        $url = base_url(ltrim($relativePath, '/'));

        return $this->respondSuccess([
            'url'               => $url,
            'path'              => $relativePath,
            'original_filename' => $file->getClientName(),
            'mime_type'         => $file->getClientMimeType(),
            'size_bytes'        => $file->getSize(),
        ], 'File uploaded successfully');
    }
}
