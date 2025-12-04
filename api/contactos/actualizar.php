<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../middleware.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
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

$data = json_decode(file_get_contents('php://input'), true);

$nombre = $data['nombre'] ?? '';
$apellido = $data['apellido'] ?? null;
$telefono = $data['telefono'] ?? '';
$email = $data['email'] ?? null;
$direccion = $data['direccion'] ?? null;
$notas = $data['notas'] ?? null;

if (!$nombre || !$telefono) {
    http_response_code(400);
    echo json_encode(['error' => 'Nombre y teléfono son obligatorios']);
    exit;
}

$pdo = getPDO();

// Verificar que el contacto pertenece al usuario
$check = $pdo->prepare("SELECT id FROM contactos WHERE id = :id AND usuario_id = :uid");
$check->execute([':id' => $id, ':uid' => $usuario_id]);
if (!$check->fetch()) {
    http_response_code(404);
    echo json_encode(['error' => 'Contacto no encontrado']);
    exit;
}

$stmt = $pdo->prepare("UPDATE contactos 
                       SET nombre = :nombre, apellido = :apellido, telefono = :telefono, email = :email, 
                           direccion = :direccion, notas = :notas
                       WHERE id = :id AND usuario_id = :uid");
$stmt->execute([
    ':nombre' => $nombre,
    ':apellido' => $apellido,
    ':telefono' => $telefono,
    ':email' => $email,
    ':direccion' => $direccion,
    ':notas' => $notas,
    ':id' => $id,
    ':uid' => $usuario_id,
]);

echo json_encode(['message' => 'Contacto actualizado correctamente']);
