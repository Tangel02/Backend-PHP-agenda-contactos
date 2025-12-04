<?php
header('Content-Type: application/json');
require_once __DIR__ . '/middleware.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$user = obtenerUsuarioDesdeToken();
$usuario_id = $user['id'];

$data = json_decode(file_get_contents('php://input'), true);

$nuevo_username = $data['username'] ?? null;
$nuevo_password = $data['password'] ?? null;

if (!$nuevo_username && !$nuevo_password) {
    http_response_code(400);
    echo json_encode(['error' => 'No hay datos para actualizar']);
    exit;
}

$pdo = getPDO();

if ($nuevo_username) {
    // Verificar duplicado
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nombre_de_usuario = :username AND id != :id");
    $stmt->execute([':username' => $nuevo_username, ':id' => $usuario_id]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['error' => 'El nombre de usuario ya existe']);
        exit;
    }
}

$fields = [];
$params = [':id' => $usuario_id];

if ($nuevo_username) {
    $fields[] = "nombre_de_usuario = :username";
    $params[':username'] = $nuevo_username;
}
if ($nuevo_password) {
    $fields[] = "password = :password";
    $params[':password'] = password_hash($nuevo_password, PASSWORD_DEFAULT);
}

$sql = "UPDATE usuarios SET " . implode(', ', $fields) . " WHERE id = :id";
$update = $pdo->prepare($sql);
$update->execute($params);

echo json_encode(['message' => 'Perfil actualizado correctamente']);
