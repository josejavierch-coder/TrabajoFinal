<?php
require __DIR__ . '/../../vendor/autoload.php';
use App\Controllers\AuthController;
use App\Controllers\UserController;

$auth = new AuthController();
if (!$auth->check()) {
    header('Location: ../login.php');
    exit;
}

$uc = new UserController();
$data = [
    'username' => trim($_POST['username'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'password' => trim($_POST['password'] ?? '')
];

$ok = $uc->create($data);
header('Location: index.php');
exit;
