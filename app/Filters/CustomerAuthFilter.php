<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\JwtHelper;

class CustomerAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');
        if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return service('response')->setJSON([
                'success' => false,
                'message' => 'Unauthorized: Authentication token is required'
            ])->setStatusCode(401);
        }

        $token = trim($matches[1]);
        $payload = JwtHelper::decode($token);
        if (!$payload || !isset($payload['user_id'])) {
            return service('response')->setJSON([
                'success' => false,
                'message' => 'Unauthorized: Token is invalid or expired'
            ])->setStatusCode(401);
        }

        // Attach user info to request
        $request->authUser = $payload;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }
}
