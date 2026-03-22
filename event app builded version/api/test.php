<?php
header("Content-Type: application/json");

$data = [
    "message" => "PHP REST API works!",
    "status" => "ok"
];

echo json_encode($data);
?>