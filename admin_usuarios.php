<?php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$mensaje = "";

// PROCESAR ALTA DE CONDUCTOR
if (isset($_POST['registrar'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = 'conductor';

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $pass, $rol]);
        $mensaje = "<div class='alert alert-success'>Conductor registrado con éxito.</div>";
    } catch (PDOException $e) {
        $mensaje = "<div class='alert alert-danger'>Error: El email ya está registrado.</div>";
    }
}

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY rol ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">⬅ Volver al Panel</a>
        </div>
    </nav>

    <div class="container">
        <?= $mensaje ?>
        <div class="row">
            <!-- Formulario de Registro -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">Registrar Nuevo Conductor</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Nombre Completo:</label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Email:</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Contraseña Temporal:</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button name="registrar" class="btn btn-success w-100">Crear Cuenta</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Lista de Usuarios -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">Usuarios en el Sistema</div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0 text-center">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Rol</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($usuarios as $u): ?>
                                <tr>
                                    <td><?= $u['nombre'] ?></td>
                                    <td><?= $u['email'] ?></td>
                                    <td><span class="badge <?= $u['rol']=='admin'?'bg-danger':'bg-info text-dark' ?>"><?= strtoupper($u['rol']) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>