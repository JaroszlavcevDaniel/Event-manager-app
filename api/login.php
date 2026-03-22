<?php
header("Access-Control-Allow-Origin: http://localhost:4200");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$helperPath = __DIR__ . '/../config/jwt_helper.php';

if (file_exists($helperPath)) {
    require_once $helperPath;
} else {
    http_response_code(500);
    echo json_encode(["error" => "Szerver hiba: A JWT segédfájl nem található!"]);
    exit;
}

$input = file_get_contents("php://input");
$data = json_decode($input, true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';


if ($username === 'admin' && $password === 'admin123') {
    $token = JWTHelper::generate(1); 

    echo json_encode([
        "token" => $token,
        "user" => "Admin"
    ]);
} else {
    http_response_code(401);
    echo json_encode(["error" => "Helytelen felhasználónév vagy jelszó!"]);
}