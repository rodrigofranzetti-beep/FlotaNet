<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$mensaje = "";
if (isset($_POST['actualizar'])) {
    $id = $_SESSION['user_id'];
    $actual = $_POST['pass_actual'];
    $nueva = $_POST['pass_nueva'];

    // Verificar pass actual
    $stmt = $pdo->prepare("SELECT password FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (password_verify($actual, $user['password'])) {
        $nueva_hash = password_hash($nueva, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        $update->execute([$nueva_hash, $id]);
        $mensaje = "<div class='alert alert-success'>Contrase&ntilde;a actualizada correctamente.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>La contrase&ntilde;a actual es incorrecta.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">⬅ Volver al Panel</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white text-center">Cambiar Mi Contraseña</div>
                    <div class="card-body">
                        <?= $mensaje ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label>Contraseña Actual:</label>
                                <input type="password" name="pass_actual" class="form-control" required>
                            </div>
                            <hr>
                            <div class="mb-3">
                                <label>Nueva Contrase&ntilde;a:</label>
                                <input type="password" name="pass_nueva" class="form-control" required minlength="6">
                            </div>
                            <button name="actualizar" class="btn btn-warning w-100">Guardar Cambios</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>