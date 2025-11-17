<?php
require __DIR__ . '/../../vendor/autoload.php';
use App\Controllers\AuthController;
use App\Controllers\UserController;

$auth = new AuthController();
if (!$auth->check()) {
    header('Location: ../login.php');
    exit;
}

$id = intval($_GET['id'] ?? 0);
$uc = new UserController();
$uc->delete($id);
header('Location: index.php');
exit;
