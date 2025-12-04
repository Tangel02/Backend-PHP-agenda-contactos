<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../middleware.php';

$user = obtenerUsuarioDesdeToken();
$usuario_id = $user['id'];

$pdo = getPDO();

// Búsqueda opcional por nombre/apellido
$search = $_GET['q'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM contactos WHERE usuario_id = :uid AND (nombre LIKE :q OR apellido LIKE :q) ORDER BY fecha_creacion DESC");
    $stmt->execute([':uid' => $usuario_id, ':q' => "%$search%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM contactos WHERE usuario_id = :uid ORDER BY fecha_creacion DESC");
    $stmt->execute([':uid' => $usuario_id]);
}

$contactos = $stmt->fetchAll();

echo json_encode($contactos);
