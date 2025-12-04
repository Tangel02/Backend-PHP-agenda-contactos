<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../middleware.php';

$user = obtenerUsuarioDesdeToken();
$usuario_id = $user['id'];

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
$stmt = $pdo->prepare("INSERT INTO contactos (usuario_id, nombre, apellido, telefono, email, direccion, notas) 
                       VALUES (:uid, :nombre, :apellido, :telefono, :email, :direccion, :notas)");
$stmt->execute([
    ':uid' => $usuario_id,
    ':nombre' => $nombre,
    ':apellido' => $apellido,
    ':telefono' => $telefono,
    ':email' => $email,
    ':direccion' => $direccion,
    ':notas' => $notas,
]);

echo json_encode(['message' => 'Contacto creado correctamente']);
