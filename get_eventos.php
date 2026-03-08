<?php
require 'config.php';

// Usamos CONCAT para unir el destino y el nombre entre paréntesis en el campo 'title'
$query = "SELECT 
            CONCAT(r.destino, ' (', u.nombre, ')') as title, 
            r.fecha_inicio as start, 
            r.fecha_fin as end 
          FROM reservas r 
          JOIN usuarios u ON r.usuario_id = u.id 
          WHERE r.estado = 'autorizado'";

$stmt = $pdo->query($query);
$eventos = $stmt->fetchAll();

// Enviamos el resultado como JSON para FullCalendar
echo json_encode($eventos);