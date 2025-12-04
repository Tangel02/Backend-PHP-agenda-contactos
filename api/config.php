<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'agenda_contactos');
define('DB_USER', 'root');
define('DB_PASS', ''); // contraseña vacía en XAMPP

define('TOKEN_LIFETIME', 3600);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
