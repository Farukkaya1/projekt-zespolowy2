<?php

header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

function json_response($status, $payload){
  http_response_code($status);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($payload, JSON_UNESCAPED_UNICODE);
  exit;
}

function field_error($field,$code,$msg){
  return ["field"=>$field,"code"=>$code,"message"=>$msg];
}

function http_response_text($code){
  $map=[400=>"Bad Request",401=>"Unauthorized",403=>"Forbidden",404=>"Not Found",409=>"Conflict",422=>"Unprocessable Entity"];
  return $map[$code] ?? "Error";
}

function error_format($status,$errors){
  return [
    "timestamp" => gmdate("Y-m-d\TH:i:s\Z"),
    "status" => $status,
    "error" => http_response_text($status),
    "fieldErrors" => $errors
  ];
}

function db_path(){
  return __DIR__ . "/../data/db.json";
}

function load_db(){
  $p = db_path();
  if(!file_exists($p)){
    @mkdir(dirname($p), 0755, true);
    file_put_contents($p,"[]");
  }
  $txt = file_get_contents($p);
  $arr = json_decode($txt, true);
  if (!is_array($arr)) return [];
  return $arr;
}

function save_db($arr){
  $p = db_path();
  @mkdir(dirname($p), 0755, true);
  $tmp = $p . '.tmp';
  file_put_contents($tmp, json_encode($arr, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
  rename($tmp, $p);
  return true;
}

function require_token(){
  // Always require Authorization: Bearer KAYA_SECRET_2025
  $headers = function_exists('getallheaders') ? getallheaders() : [];
  $authHeader = "";
  if (isset($headers['Authorization'])) $authHeader = $headers['Authorization'];
  if (isset($headers['authorization'])) $authHeader = $headers['authorization'];
  if (!$authHeader && isset($_SERVER['HTTP_AUTHORIZATION'])) $authHeader = $_SERVER['HTTP_AUTHORIZATION'];

  if (!$authHeader){
    json_response(401, error_format(401, []));
  }
  $expected = "Bearer KAYA_SECRET_2025";
  if (trim($authHeader) !== $expected){
    json_response(403, error_format(403, []));
  }
}
