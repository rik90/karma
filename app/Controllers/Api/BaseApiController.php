<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Libraries\JwtHelper;

class BaseApiController extends ResourceController
{
    protected $format = 'json';

    /**
     * Resolve active client language ('en' or 'bn')
     */
    protected function getLanguage(): string
    {
        $lang = $this->request->getGet('lang');
        if ($lang && in_array($lang, ['en', 'bn'])) {
            return $lang;
        }

        $headerLang = $this->request->getHeaderLine('Accept-Language');
        if ($headerLang) {
            if (str_contains($headerLang, 'en')) {
                return 'en';
            }
        }

        return 'bn'; // Default language is Bengali
    }

    /**
     * Standardized Success Response Envelope
     */
    protected function respondSuccess($data = null, string $message = 'Success', $meta = null, int $code = 200)
    {
        $response = [
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ];

        if ($meta !== null) {
            $response['meta'] = $meta;
        }

        return $this->respond($response, $code);
    }

    /**
     * Standardized Error Response Envelope
     */
    protected function respondError(string $message = 'An error occurred', int $code = 400, $errors = null)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return $this->respond($response, $code);
    }

    /**
     * Extract and verify Bearer JWT token from Authorization header
     */
    protected function getAuthUser(): ?array
    {
        $authHeader = $this->request->getHeaderLine('Authorization');
        if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return null;
        }

        $token = trim($matches[1]);
        $payload = JwtHelper::decode($token);
        if (!$payload || !isset($payload['user_id'])) {
            return null;
        }

        return $payload;
    }

    /**
     * Extract and verify Bearer JWT token for Admin
     */
    protected function getAuthAdmin(): ?array
    {
        $authHeader = $this->request->getHeaderLine('Authorization');
        if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return null;
        }

        $token = trim($matches[1]);
        $payload = JwtHelper::decode($token);
        if (!$payload || !isset($payload['admin_id'])) {
            return null;
        }

        return $payload;
    }

    /**
     * Decorate an entity with resolved bilingual attributes
     */
    protected function formatBilingualRow(array $row, array $fields, string $lang): array
    {
        foreach ($fields as $field) {
            $langKey = "{$field}_{$lang}";
            $fallbackKey = ($lang === 'bn') ? "{$field}_en" : "{$field}_bn";

            if (isset($row[$langKey]) && $row[$langKey] !== null && $row[$langKey] !== '') {
                $row[$field] = $row[$langKey];
            } elseif (isset($row[$fallbackKey])) {
                $row[$field] = $row[$fallbackKey];
            } else {
                $row[$field] = null;
            }
        }
        return $row;
    }

    /**
     * Decorate multiple rows with resolved bilingual attributes
     */
    protected function formatBilingualRows(array $rows, array $fields, string $lang): array
    {
        return array_map(function ($row) use ($fields, $lang) {
            return $this->formatBilingualRow($row, $fields, $lang);
        }, $rows);
    }
}
