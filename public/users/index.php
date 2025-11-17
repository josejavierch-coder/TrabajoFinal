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
$users = $uc->index();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Usuarios</title></head>
<body>
<p>Conectado como: <?=htmlspecialchars($auth->user()['username'])?> | <a href="../logout.php">Salir</a></p>
<h2>Lista de Usuarios</h2>
<p><a href="create.php">Crear nuevo usuario</a></p>
<table border="1" cellpadding="4">
    <tr><th>ID</th><th>Usuario</th><th>Email</th><th>Fecha registro</th><th>Acciones</th></tr>
    <?php foreach($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= $u['created_at'] ?></td>
        <td>
            <a href="edit.php?id=<?= $u['id'] ?>">Editar</a>
            <a href="delete.php?id=<?= $u['id'] ?>" onclick="return confirm('Eliminar usuario?')">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
