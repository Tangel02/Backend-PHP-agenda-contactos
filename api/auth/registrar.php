<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (!$username || !$password) {
    http_response_code(400);
    echo json_encode(['error' => 'Usuario y contraseña son obligatorios']);
    exit;
}

$pdo = getPDO();

// Verificar que no exista
$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nombre_de_usuario = :username LIMIT 1");
$stmt->execute([':username' => $username]);
if ($stmt->fetch()) {
    http_response_code(400);
    echo json_encode(['error' => 'El nombre de usuario ya existe']);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$insert = $pdo->prepare("INSERT INTO usuarios (nombre_de_usuario, password) VALUES (:username, :password)");
$insert->execute([
    ':username' => $username,
    ':password' => $hash
]);

echo json_encode(['message' => 'Usuario registrado correctamente']);
