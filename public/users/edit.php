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
$id = intval($_GET['id'] ?? 0);
$user = $uc->edit($id);
if (!$user) {
    echo "Usuario no encontrado";
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Editar Usuario</title></head>
<body>
<p><a href="index.php">Volver</a></p>
<h2>Editar Usuario</h2>
<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    <label>Usuario: <input type="text" name="username" value="<?=htmlspecialchars($user['username'])?>" required></label><br>
    <label>Email: <input type="email" name="email" value="<?=htmlspecialchars($user['email'])?>" required></label><br>
    <button type="submit">Actualizar</button>
</form>
</body>
</html>
