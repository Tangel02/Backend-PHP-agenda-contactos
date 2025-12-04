<?php
header('Content-Type: application/json');
require_once __DIR__ . '/middleware.php';

$user = obtenerUsuarioDesdeToken();

echo json_encode([
    'id' => $user['id'],
    'username' => $user['nombre_de_usuario'],
    'fecha_registro' => $user['fecha_registro'],
]);
