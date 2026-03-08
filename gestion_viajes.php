<?php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Lógica para borrar un viaje
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM reservas WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: gestion_viajes.php?msg=eliminado");
    exit;
}

// Obtener todos los viajes con el nombre del conductor
$viajes = $pdo->query("SELECT r.*, u.nombre FROM reservas r JOIN usuarios u ON r.usuario_id = u.id ORDER BY r.fecha_inicio DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión Histórica de Viajes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">⬅ Volver al Panel</a>
            <span class="navbar-text">Administración de Registros</span>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4">Historial y Gestión de Viajes</h2>
        
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">Operación realizada con éxito.</div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Conductor</th>
                                <th>Destino</th>
                                <th>Desde</th>
                                <th>Hasta</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($viajes as $v): ?>
                            <tr>
                                <td><strong><?= $v['nombre'] ?></strong></td>
                                <td><?= $v['destino'] ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($v['fecha_inicio'])) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($v['fecha_fin'])) ?></td>
                                <td>
                                    <?php 
                                    $clase = ($v['estado'] == 'autorizado') ? 'bg-success' : (($v['estado'] == 'pendiente') ? 'bg-warning text-dark' : 'bg-danger');
                                    ?>
                                    <span class="badge <?= $clase ?>"><?= strtoupper($v['estado']) ?></span>
                                </td>
                                <td>
                                    <a href="editar_viaje.php?id=<?= $v['id'] ?>" class="btn btn-sm btn-primary">Editar</a>
                                    <a href="javascript:void(0)" onclick="confirmarBorrado(<?= $v['id'] ?>)" class="btn btn-sm btn-danger">Borrar</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    function confirmarBorrado(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este registro de forma permanente?')) {
            window.location.href = 'gestion_viajes.php?eliminar=' + id;
        }
    }
    </script>
</body>
</html>