<?php

header("Access-Control-Allow-Origin: http://localhost:4200");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}


require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/jwt_helper.php"; 


$headers = apache_request_headers();
$authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';
$userData = null;

if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    $userData = JWTHelper::verify($matches[1]);
}

if (!$userData) {
    http_response_code(401);
    echo json_encode(["error" => "Érvénytelen token vagy nincs bejelentkezve!"]);
    exit;
}


$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;



if ($method === 'GET') {
    if ($id) {
        $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC) ?: ["error" => "Nincs ilyen rekord"]);
    } else {
        $stmt = $conn->prepare("SELECT * FROM events ORDER BY occurrence DESC");
        $stmt->execute();
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}

elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['title'], $data['occurrence'])) {
        http_response_code(400);
        echo json_encode(["error" => "Hiányzó adatok"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO events (user_id, title, occurrence, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $userData['user_id'], 
        $data['title'], 
        $data['occurrence'], 
        $data['description'] ?? ''
    ]);
    echo json_encode(["status" => "success", "id" => $conn->lastInsertId()]);
}

elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!$id || !$data) {
        http_response_code(400);
        echo json_encode(["error" => "Hiányzó ID vagy adatok"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE events SET title = ?, occurrence = ?, description = ? WHERE id = ?");
    $stmt->execute([$data['title'], $data['occurrence'], $data['description'], $id]);
    echo json_encode(["status" => "success"]);
}

elseif ($method === 'DELETE') {
    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "Hiányzó ID"]);
        exit;
    }
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(["status" => "success"]);
}