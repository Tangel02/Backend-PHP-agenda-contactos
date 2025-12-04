<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../middleware.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$user = obtenerUsuarioDesdeToken();
$usuario_id = $user['id'];

$id = $_GET['id'] ?? null;
if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID de contacto requerido']);
    exit;
}

$pdo = getPDO();

$check = $pdo->prepare("SELECT id FROM contactos WHERE id = :id AND usuario_id = :uid");
$check->execute([':id' => $id, ':uid' => $usuario_id]);
if (!$check->fetch()) {
    http_response_code(404);
    echo json_encode(['error' => 'Contacto no encontrado']);
    exit;
}

$del = $pdo->prepare("DELETE FROM contactos WHERE id = :id AND usuario_id = :uid");
$del->execute([':id' => $id, ':uid' => $usuario_id]);

echo json_encode(['message' => 'Contacto eliminado correctamente']);
