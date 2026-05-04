<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$key = trim(file_get_contents("key.txt"));
$act = $_GET['act'] ?? '';

if ($act === 'get') {
    echo json_encode(["km" => $key]);
} elseif ($act === 'check') {
    $input = $_GET['k'] ?? '';
    echo json_encode(["ok" => $input === $key]);
}
?>
