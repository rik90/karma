<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\JwtHelper;

class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');
        if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            // Also check session if called from web admin browser session
            $session = session();
            if ($session->get('admin_id')) {
                return;
            }

            return service('response')->setJSON([
                'success' => false,
                'message' => 'Unauthorized: Admin authentication required'
            ])->setStatusCode(401);
        }

        $token = trim($matches[1]);
        $payload = JwtHelper::decode($token);
        if (!$payload || !isset($payload['admin_id'])) {
            return service('response')->setJSON([
                'success' => false,
                'message' => 'Unauthorized: Admin session expired or invalid'
            ])->setStatusCode(401);
        }

        // Check required role argument if provided (e.g., 'super_admin')
        if (!empty($arguments)) {
            $requiredRoles = is_array($arguments) ? $arguments : explode(',', $arguments);
            if (!in_array($payload['role'], $requiredRoles) && $payload['role'] !== 'super_admin') {
                return service('response')->setJSON([
                    'success' => false,
                    'message' => 'Forbidden: You do not have permission to access this resource'
                ])->setStatusCode(403);
            }
        }

        $request->authAdmin = $payload;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
