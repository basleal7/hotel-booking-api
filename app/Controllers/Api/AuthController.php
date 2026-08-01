<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class AuthController extends BaseController
{
    use ResponseTrait;

    public function register()
    {
        $data = $this->request->getJSON(true);

        $userModel = new UserModel();

        // Check if email already exists
        $existing = $userModel->where('email', $data['email'])->first();
        if ($existing) {
            return $this->fail('Email is already registered', 400);
        }

        // Hash the password before saving — never store plain text
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

        $userModel->insert([
    'full_name' => $data['full_name'],
    'email'     => $data['email'],
    'phone'     => $data['phone'] ?? null,
    'password'  => $hashedPassword,
    'role'      => 'customer',
]);

        return $this->respondCreated([
            'success' => true,
            'message' => 'Account created successfully',
        ]);
    }


            public function login()
{
    $data = $this->request->getJSON(true);

    $userModel = new \App\Models\UserModel();
    $user = $userModel->where('email', $data['email'])->first();

    if (!$user) {
        return $this->fail('Invalid email or password', 400);
    }

    if (!password_verify($data['password'], $user['password'])) {
        return $this->fail('Invalid email or password', 400);
    }

    // Build the JWT payload
    $payload = [
        'iss' => 'hotel_booking_api',           // who issued the token
        'iat' => time(),                         // issued-at timestamp
        'exp' => time() + (60 * 60 * 24),        // expires in 24 hours
        'sub' => $user['id'],                    // subject: the user's id
        'email' => $user['email'],
        'role' => $user['role'],
    ];

    $key = getenv('JWT_SECRET');
    $token = \Firebase\JWT\JWT::encode($payload, $key, 'HS256');

    return $this->respond([
        'success' => true,
        'token' => $token,
        'user' => [
    'id' => $user['id'],
    'full_name' => $user['full_name'],
    'email' => $user['email'],
    'phone' => $user['phone'],
    'role' => $user['role'],
],
    ]);
}
public function changePassword()
{
    $data = $this->request->getJSON(true);
    $userId = $this->request->user->sub;

    $userModel = new \App\Models\UserModel();
    $user = $userModel->find($userId);

    if (!$user) {
        return $this->failNotFound('User not found');
    }

    if (!password_verify($data['current_password'], $user['password'])) {
        return $this->fail('Current password is incorrect', 400);
    }

    $newHashedPassword = password_hash($data['new_password'], PASSWORD_BCRYPT);
    $userModel->update($userId, ['password' => $newHashedPassword]);

    return $this->respond([
        'success' => true,
        'message' => 'Password changed successfully',
    ]);
}
public function forgotPassword()
{
    $data = $this->request->getJSON(true);

    $userModel = new \App\Models\UserModel();
    $user = $userModel->where('email', $data['email'])->first();

    if (!$user) {
        return $this->fail('No account found with that email', 400);
    }

    // Generate a 6-digit reset code, valid for 15 minutes
    $code = (string) random_int(100000, 999999);
    $userModel->update($user['id'], [
        'reset_code' => $code,
        'reset_code_expires' => date('Y-m-d H:i:s', strtotime('+15 minutes')),
    ]);

    // DEMO MODE: normally this would be emailed, not returned in the response.
    // Since no email service is configured, we return it directly for testing.
    return $this->respond([
        'success' => true,
        'message' => 'Reset code generated (demo mode — normally sent via email)',
        'demo_code' => $code,
    ]);
}

public function resetPassword()
{
    $data = $this->request->getJSON(true);

    $userModel = new \App\Models\UserModel();
    $user = $userModel->where('email', $data['email'])->first();

    if (!$user) {
        return $this->fail('Invalid request', 400);
    }

    if ($user['reset_code'] !== $data['code']) {
        return $this->fail('Invalid reset code', 400);
    }

    if (strtotime($user['reset_code_expires']) < time()) {
        return $this->fail('Reset code has expired', 400);
    }

    $newHashedPassword = password_hash($data['new_password'], PASSWORD_BCRYPT);
    $userModel->update($user['id'], [
        'password' => $newHashedPassword,
        'reset_code' => null,
        'reset_code_expires' => null,
    ]);

    return $this->respond([
        'success' => true,
        'message' => 'Password reset successfully',
    ]);
}
}