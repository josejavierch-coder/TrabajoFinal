<?php
namespace App\Controllers;

use App\Models\User;
use App\Helpers\Session;

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login($username, $password) {
        $user = $this->userModel->findByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            Session::set('user', [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email']
            ]);
            // regenerar id de sesión
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            return true;
        }
        return false;
    }

    public function logout() {
        Session::destroy();
    }

    public function check() {
        return Session::get('user') !== null;
    }

    public function user() {
        return Session::get('user');
    }
}
