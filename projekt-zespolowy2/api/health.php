<?php
// api/health.php
header('Content-Type: application/json; charset=utf-8');
$ok = is_writable(dirname(__DIR__ . "/../data/db.json")) || file_exists(__DIR__ . "/../data/db.json");
echo json_encode(["status"=>"UP", "db_exists" => file_exists(__DIR__ . "/../data/db.json")], JSON_UNESCAPED_UNICODE);
