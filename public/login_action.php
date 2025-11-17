<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Helpers\Session;

Session::start();

$auth = new AuthController();
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($auth->login($username, $password)) {
    header('Location: users/index.php');
    exit;
} else {
    Session::set('error', 'Usuario o contraseña incorrectos');
    header('Location: login.php');
    exit;
}
