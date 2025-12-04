<?php
require_once __DIR__ . '/db.php';

function obtenerUsuarioDesdeToken() {
    $headers = null;

    if (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
    }

    $auth = $headers['Authorization'] ?? $headers['authorization'] ?? ($_SERVER['HTTP_AUTHORIZATION'] ?? '');

    if (!$auth || stripos($auth, 'Bearer ') !== 0) {
        http_response_code(401);
        echo json_encode(['error' => 'Token no proporcionado']);
        exit;
    }

    $token = trim(substr($auth, 7));

    if (!$token) {
        http_response_code(401);
        echo json_encode(['error' => 'Token vacío']);
        exit;
    }

    $pdo = getPDO();
    $stmt = $pdo->prepare("SELECT id, nombre_de_usuario, fecha_registro, token_expira 
                           FROM usuarios 
                           WHERE token = :token LIMIT 1");
    $stmt->execute([':token' => $token]);
    $user = $stmt->fetch();

    if (!$user) {
        http_response_code(401);
        echo json_encode(['error' => 'Token inválido']);
        exit;
    }

    $expira = strtotime($user['token_expira']);
    if ($expira < time()) {
        http_response_code(401);
        echo json_encode(['error' => 'Token expirado']);
        exit;
    }

    return $user;
}
