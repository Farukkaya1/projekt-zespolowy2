<?php
require __DIR__ . "/_lib.php";

require_token();


$raw = file_get_contents('php://input');
$ct = $_SERVER['CONTENT_TYPE'] ?? '';
$payload = [];
if (stripos($ct, 'application/json') !== false){
  $payload = json_decode($raw, true) ?? [];
} else {
  $payload = $_POST;
}

$email = $payload['email'] ?? ($_GET['email'] ?? '');
if (!$email){
  json_response(400, error_format(400, [field_error("email","REQUIRED","Email jest wymagany do usunięcia")] ));
}

$db = load_db();
$found = false;
$new = [];
foreach($db as $row){
  if (isset($row['email']) && mb_strtolower($row['email']) === mb_strtolower($email)){
    $found = true;
    continue;
  }
  $new[] = $row;
}

if (!$found){
  json_response(404, error_format(404, []));
}

save_db($new);
json_response(200, ["message" => "Deleted", "email" => $email]);
