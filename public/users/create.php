<?php
require __DIR__ . '/../../vendor/autoload.php';
use App\Controllers\AuthController;

$auth = new AuthController();
if (!$auth->check()) {
    header('Location: ../login.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Crear Usuario</title></head>
<body>
<p><a href="index.php">Volver</a></p>
<h2>Crear Usuario</h2>
<form action="store.php" method="post">
    <label>Usuario: <input type="text" name="username" required></label><br>
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Contraseña: <input type="password" name="password" required></label><br>
    <button type="submit">Guardar</button>
</form>
</body>
</html>
