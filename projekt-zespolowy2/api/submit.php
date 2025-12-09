<?php
require __DIR__ . "/_lib.php";
require_token();

$raw = file_get_contents('php://input');
$data = [];
$ct = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($ct, 'application/json') !== false){
  $data = json_decode($raw, true) ?? [];
} else {
  $data = $_POST;
}

function maybe_trim($v){ return is_string($v) ? trim($v) : $v; }

$name = maybe_trim($data['name'] ?? '');
$email = maybe_trim($data['email'] ?? '');
$price = isset($data['price']) ? $data['price'] : null;
$birthDate = maybe_trim($data['birthDate'] ?? '');
$code = maybe_trim($data['code'] ?? '');

$errors = [];

if (!is_string($name) || strlen($name) < 3 || strlen($name) > 50)
  $errors[] = field_error("name","INVALID_LENGTH","Imię: 3–50 znaków.");

if (!filter_var($email, FILTER_VALIDATE_EMAIL))
  $errors[] = field_error("email","INVALID_FORMAT","Niepoprawny email.");

if (!is_numeric($price) || ($price + 0) <= 0)
  $errors[] = field_error("price","INVALID_VALUE","Cena musi być > 0.");

$today = date("Y-m-d");
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthDate) || $birthDate > $today)
  $errors[] = field_error("birthDate","INVALID_DATE","Data w przyszłości lub zły format (YYYY-MM-DD).");

if (!is_string($code) || !preg_match('/^[A-Za-z0-9-]{4,20}$/', $code))
  $errors[] = field_error("code","INVALID_FORMAT","Kod 4–20, litery/cyfry/myślnik.");

if ($errors){
  json_response(400, error_format(400, $errors));
}

$db = load_db();
foreach($db as $row){
  if (isset($row['email']) && mb_strtolower($row['email']) === mb_strtolower($email)){
    json_response(409, error_format(409, [field_error("email","DUPLICATE","Duplikat e-mail")] ));
  }
  if (isset($row['code']) && $row['code'] === $code){
    json_response(409, error_format(409, [field_error("code","DUPLICATE","Duplikat kodu")] ));
  }
}

$entry = [
  "name" => $name,
  "email" => $email,
  "price" => 0 + $price,
  "birthDate" => $birthDate,
  "code" => $code
];

$db[] = $entry;
save_db($db);

json_response(201, ["message" => "Created"]);
