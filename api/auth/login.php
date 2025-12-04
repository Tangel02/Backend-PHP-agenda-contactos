<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../config.php';

$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (!$username || !$password) {
    http_response_code(400);
    echo json_encode(['error' => 'Usuario y contraseña son obligatorios']);
    exit;
}

$pdo = getPDO();
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nombre_de_usuario = :username LIMIT 1");
$stmt->execute([':username' => $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Credenciales inválidas']);
    exit;
}

$token = bin2hex(random_bytes(32));
$expira = date('Y-m-d H:i:s', time() + TOKEN_LIFETIME);

$update = $pdo->prepare("UPDATE usuarios SET token = :token, token_expira = :expira WHERE id = :id");
$update->execute([
    ':token' => $token,
    ':expira' => $expira,
    ':id' => $user['id']
]);

echo json_encode([
    'token' => $token,
    'user' => [
        'id' => $user['id'],
        'username' => $user['nombre_de_usuario'],
        'fecha_registro' => $user['fecha_registro']
    ]
]);
