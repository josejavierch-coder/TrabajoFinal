<?php
require __DIR__ . '/../../vendor/autoload.php';
use App\Controllers\AuthController;
use App\Controllers\UserController;

$auth = new AuthController();
if (!$auth->check()) {
    header('Location: ../login.php');
    exit;
}

$id = intval($_POST['id'] ?? 0);
$data = [
    'username' => trim($_POST['username'] ?? ''),
    'email' => trim($_POST['email'] ?? '')
];

$uc = new UserController();
$uc->update($id, $data);
header('Location: index.php');
exit;
