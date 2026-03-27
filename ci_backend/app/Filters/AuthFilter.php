<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine("Authorization");

        if (!$header) {
            return response()->setJSON([
                "error" => "Token required"
            ])->setStatusCode(401);
        }

        $token = str_replace("Bearer ", "", $header);

        try {
            $key = getenv('encryption.key') ?: "my_secret_key";

            $decoded = JWT::decode($token, new Key($key, 'HS256'));

        } catch (\Exception $e) {
            return response()->setJSON([
                "error" => "Invalid or expired token"
            ])->setStatusCode(401);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }
}