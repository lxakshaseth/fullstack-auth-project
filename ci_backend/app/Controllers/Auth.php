<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Firebase\JWT\JWT;

class Auth extends ResourceController
{
    // 🔥 REGISTER API (SAFE + VALIDATION)
    public function register()
    {
        $db = \Config\Database::connect();
        $data = $this->request->getJSON(true);

        if (
            !$data ||
            !isset(
                $data['email'],
                $data['first_name'],
                $data['last_name'],
                $data['password'],
                $data['university_name'],
                $data['gender'],
                $data['year_joined']
            )
        ) {
            return $this->respond([
                "error" => "All fields are required"
            ], 400);
        }

        $userData = [
            'email' => $data['email'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT)
        ];

        $db->table('auth_user')->insert($userData);
        $user_id = $db->insertID();

        $teacherData = [
            'user_id' => $user_id,
            'university_name' => $data['university_name'],
            'gender' => $data['gender'],
            'year_joined' => $data['year_joined']
        ];

        $db->table('teachers')->insert($teacherData);

        return $this->respond([
            "message" => "Registered Successfully",
            "user_id" => $user_id
        ]);
    }

    // 🔐 LOGIN API (JWT)
    public function login()
    {
        $db = \Config\Database::connect();
        $data = $this->request->getJSON(true);

        if (!$data || empty($data['email']) || empty($data['password'])) {
            return $this->respond(["error" => "Email & Password required"], 400);
        }

        $user = $db->table('auth_user')
                   ->where('email', $data['email'])
                   ->get()
                   ->getRowArray();

        if (!$user) {
            return $this->respond(["error" => "User not found"], 404);
        }

        if (!password_verify($data['password'], $user['password'])) {
            return $this->respond(["error" => "Wrong password"], 401);
        }

        $key = getenv('encryption.key') ?: "my_secret_key";

        $payload = [
            "iat" => time(),
            "exp" => time() + 3600,
            "user_id" => $user['id'],
            "email" => $user['email']
        ];

        $token = JWT::encode($payload, $key, 'HS256');

        return $this->respond([
            "message" => "Login successful",
            "token" => $token
        ]);
    }

    // 🔒 PROTECTED API (FINAL STEP)
    public function dashboard()
    {
        return $this->respond([
            "message" => "Welcome! You are authorized 🔐"
        ]);
    }
}