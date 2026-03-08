<?php
require 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit; }

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM reservas WHERE id = ?");
$stmt->execute([$id]);
$reserva = $stmt->fetch();

if (!$reserva) die("Viaje no encontrado.");

// Lógica de actualización
if (isset($_POST['actualizar'])) {
    $sql = "UPDATE reservas SET usuario_id=?, destino=?, acompanantes=?, fecha_inicio=?, fecha_fin=?, estado=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['usuario_id'], 
        $_POST['destino'], 
        $_POST['acompanantes'], 
        $_POST['inicio'], 
        $_POST['fin'], 
        $_POST['estado'], 
        $id
    ]);
    header("Location: gestion_viajes.php?msg=editado");
    exit;
}

$usuarios = $pdo->query("SELECT id, nombre FROM usuarios ORDER BY nombre ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Viaje</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">Editar Información del Viaje</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Responsable:</label>
                        <select name="usuario_id" class="form-select">
                            <?php foreach($usuarios as $u): ?>
                                <option value="<?= $u['id'] ?>" <?= ($u['id'] == $reserva['usuario_id']) ? 'selected' : '' ?>>
                                    <?= $u['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Destino:</label>
                        <input type="text" name="destino" class="form-control" value="<?= $reserva['destino'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Acompañantes:</label>
                        <textarea name="acompanantes" class="form-control"><?= $reserva['acompanantes'] ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Salida:</label>
                        <input type="datetime-local" name="inicio" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($reserva['fecha_inicio'])) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Regreso:</label>
                        <input type="datetime-local" name="fin" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($reserva['fecha_fin'])) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Estado del Viaje:</label>
                        <select name="estado" class="form-select">
                            <option value="pendiente" <?= ($reserva['estado'] == 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
                            <option value="autorizado" <?= ($reserva['estado'] == 'autorizado') ? 'selected' : '' ?>>Autorizado</option>
                            <option value="rechazado" <?= ($reserva['estado'] == 'rechazado') ? 'selected' : '' ?>>Rechazado</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="gestion_viajes.php" class="btn btn-secondary">Cancelar</a>
                        <button name="actualizar" class="btn btn-success">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>