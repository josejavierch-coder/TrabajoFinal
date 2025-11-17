<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;

$auth = new AuthController();

if ($auth->check()) {
    header('Location: users/index.php');
    exit;
} else {
    header('Location: login.php');
    exit;
}
