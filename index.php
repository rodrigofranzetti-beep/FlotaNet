<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$rol = $_SESSION['rol'];

// --- 1. LÓGICA DE PROCESAMIENTO (ADMIN Y CONDUCTOR) ---

// A. Admin asigna viaje directo (a cualquiera, incluido él mismo)
if (isset($_POST['asignar_directo']) && $rol == 'admin') {
    $stmt = $pdo->prepare("INSERT INTO reservas (usuario_id, destino, acompanantes, fecha_inicio, fecha_fin, estado) VALUES (?,?,?,?,?,'autorizado')");
    $stmt->execute([$_POST['conductor_id'], $_POST['destino'], $_POST['acompanantes'], $_POST['inicio'], $_POST['fin']]);
    $msg = "Viaje registrado y autorizado con éxito.";
}

// B. Conductor solicita viaje
if (isset($_POST['reservar_conductor']) && $rol == 'conductor') {
    $stmt = $pdo->prepare("INSERT INTO reservas (usuario_id, destino, acompanantes, fecha_inicio, fecha_fin, estado) VALUES (?,?,?,?,?,'pendiente')");
    $stmt->execute([$user_id, $_POST['destino'], $_POST['acompanantes'], $_POST['inicio'], $_POST['fin']]);
    $msg = "Tu solicitud ha sido enviada al administrador.";
}

// C. Admin aprueba o rechaza solicitudes
if (isset($_GET['accion']) && $rol == 'admin') {
    $stmt = $pdo->prepare("UPDATE reservas SET estado = ? WHERE id = ?");
    $stmt->execute([$_GET['accion'], $_GET['id']]);
    header("Location: index.php?res=ok");
    exit;
}

// --- 2. CONSULTAS PARA LAS TABLAS ---

if ($rol == 'admin') {
    // Solicitudes que esperan aprobación
    $pendientes = $pdo->query("SELECT r.*, u.nombre FROM reservas r JOIN usuarios u ON r.usuario_id = u.id WHERE r.estado = 'pendiente' ORDER BY r.fecha_inicio ASC")->fetchAll();
    // Lista para el selector dinámico (Admins y Conductores)
    $usuarios_lista = $pdo->query("SELECT id, nombre, rol FROM usuarios ORDER BY nombre ASC")->fetchAll();
} else {
    // El conductor ve sus propias solicitudes pendientes o rechazadas
    $stmt = $pdo->prepare("SELECT * FROM reservas WHERE usuario_id = ? AND estado != 'autorizado' ORDER BY id DESC");
    $stmt->execute([$user_id]);
    $mis_solicitudes = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Gestión Vehicular</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <style>
        .btn-xs { padding: 0.1rem 0.4rem; font-size: 0.75rem; }
        .card-header { font-weight: bold; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">🚗 Control de Vehículo</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if ($rol == 'admin'): ?>
                <li class="nav-item"><a class="nav-link text-white" href="admin_usuarios.php">👥 Usuarios</a></li>
		<li class="nav-item"><a class="nav-link text-white fw-bold" href="gestion_viajes.php">📋 Listado de Viajes</a></li>

                <?php endif; ?>
                <li class="nav-item"><a class="nav-link text-white" href="perfil.php">🔑 Mi Perfil</a></li>
            </ul>
            <span class="navbar-text text-white me-3">Hola, <strong><?= $_SESSION['nombre'] ?></strong> (<?= ucfirst($rol) ?>)</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Salir</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    
    <?php if(isset($msg)): ?>
        <div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="row">
        
        <!-- ================= COLUMNA DE ACCIONES (IZQUIERDA) ================= -->
        <div class="col-lg-4">
            
            <!-- FORMULARIO ADMIN: ASIGNAR -->
            <?php if ($rol == 'admin'): ?>
            <div class="card shadow-sm mb-4 border-primary">
                <div class="card-header bg-primary text-white">Asignar / Registrar Viaje</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-2">
                            <label class="small fw-bold">Responsable:</label>
                            <select name="conductor_id" class="form-select form-select-sm" required>
                                <?php foreach($usuarios_lista as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= ($u['id'] == $user_id) ? 'selected' : '' ?>>
                                        <?= $u['nombre'] ?> <?= ($u['rol'] == 'admin') ? '(Admin)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Destino:</label>
                            <input type="text" name="destino" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Acompañantes:</label>
                            <input type="text" name="acompanantes" class="form-control form-control-sm">
                        </div>
                        <div class="row mb-3">
                            <div class="col"><label class="small fw-bold">Salida:</label><input type="datetime-local" name="inicio" class="form-control form-control-sm" required></div>
                            <div class="col"><label class="small fw-bold">Regreso:</label><input type="datetime-local" name="fin" class="form-control form-control-sm" required></div>
                        </div>
                        <button name="asignar_directo" class="btn btn-primary btn-sm w-100">Registrar Viaje Autorizado</button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- FORMULARIO CONDUCTOR: SOLICITAR -->
            <?php if ($rol == 'conductor'): ?>
            <div class="card shadow-sm mb-4 border-success">
                <div class="card-header bg-success text-white">Solicitar Uso de Camioneta</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-2">
                            <label class="small fw-bold">Destino:</label>
                            <input type="text" name="destino" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Acompañantes:</label>
                            <textarea name="acompanantes" class="form-control form-control-sm" rows="2"></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Fecha/Hora Salida:</label>
                            <input type="datetime-local" name="inicio" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Fecha/Hora Regreso:</label>
                            <input type="datetime-local" name="fin" class="form-control form-control-sm" required>
                        </div>
                        <button name="reservar_conductor" class="btn btn-success btn-sm w-100">Enviar Solicitud</button>
                    </form>
                </div>
            </div>

            <!-- LISTA DE MIS PENDIENTES (CONDUCTOR) -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white small">Mis Solicitudes Pendientes</div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0 small">
                        <tbody>
                            <?php foreach($mis_solicitudes as $ms): ?>
                            <tr>
                                <td class="ps-2"><?= $ms['destino'] ?><br><span class="text-muted"><?= date('d/m H:i', strtotime($ms['fecha_inicio'])) ?></span></td>
                                <td class="align-middle text-end pe-2">
                                    <span class="badge <?= $ms['estado']=='pendiente'?'bg-warning text-dark':'bg-danger' ?>"><?= $ms['estado'] ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

        </div>

        <!-- ================= COLUMNA DE GESTIÓN Y CALENDARIO (DERECHA) ================= -->
        <div class="col-lg-8">
            
            <!-- PANEL ADMIN: APROBAR SOLICITUDES -->
            <?php if ($rol == 'admin'): ?>
            <div class="card shadow-sm mb-4 border-warning">
                <div class="card-header bg-warning">Solicitudes de Conductores por Aprobar</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0 align-middle">
                            <thead class="table-light">
                                <tr class="small">
                                    <th>Conductor</th>
                                    <th>Destino</th>
                                    <th>Desde</th>
                                    <th>Hasta</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <?php foreach($pendientes as $p): ?>
                                <tr>
                                    <td class="ps-2"><strong><?= $p['nombre'] ?></strong></td>
                                    <td><?= $p['destino'] ?></td>
                                    <td><?= date('d/m H:i', strtotime($p['fecha_inicio'])) ?></td>
                                    <td><?= date('d/m H:i', strtotime($p['fecha_fin'])) ?></td>
                                    <td class="text-end pe-2">
                                        <a href="?accion=autorizado&id=<?= $p['id'] ?>" class="btn btn-success btn-xs" title="Aprobar">✔</a>
                                        <a href="?accion=rechazado&id=<?= $p['id'] ?>" class="btn btn-danger btn-xs" title="Rechazar">✖</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($pendientes)): ?> <tr><td colspan="5" class="text-center p-3 text-muted">No hay solicitudes pendientes.</td></tr> <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- CALENDARIO PARA TODOS -->
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">📅 Calendario de Ocupación (Viajes Autorizados)</div>
                <div class="card-body">
                    <div id="calendar" style="min-height: 500px;"></div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' },
        events: 'get_eventos.php'
    });
    calendar.render();
});
</script>
</body>
</html>