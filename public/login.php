<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use App\Helpers\Session;

$auth = new AuthController();
Session::start();

$error = Session::get('error');
Session::set('error', null);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if ($error): ?>
    <p style="color:red;"><?=htmlspecialchars($error)?></p>
<?php endif; ?>
<form action="login_action.php" method="post">
    <label>Usuario: <input type="text" name="username" required></label><br>
    <label>Contraseña: <input type="password" name="password" required></label><br>
    <button type="submit">Ingresar</button>
</form>
</body>
</html>
