<?php
require __DIR__ . "/_lib.php";

$email = $_GET["email"] ?? "";
$db = load_db();

if ($email !== "") {
  foreach($db as $row){
    if (isset($row["email"]) && mb_strtolower($row["email"]) === mb_strtolower($email)){
      json_response(200, $row);
    }
  }
  json_response(404, error_format(404, []));
}

// If no email param, return full list (safe read)
json_response(200, ["items" => array_values($db)]);
