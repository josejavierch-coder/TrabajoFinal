<?php
namespace App\Controllers;

use App\Models\User;
use App\Helpers\Session;

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function index() {
        return $this->userModel->all();
    }

    public function create($data) {
        // validar básico
        if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
            return false;
        }
        // hashear password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->userModel->create($data);
    }

    public function edit($id) {
        return $this->userModel->find($id);
    }

    public function update($id, $data) {
        // no actualizamos password aquí por simplicidad
        return $this->userModel->update($id, $data);
    }

    public function delete($id) {
        return $this->userModel->delete($id);
    }
}
