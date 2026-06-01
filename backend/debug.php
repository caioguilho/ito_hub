<?php
// Debug file to check what's being received

// Show all errors
error_reporting(E_ALL);
ini_set('display_errors', '1');

header("Content-Type: application/json; charset=utf-8");

// Get raw input
$rawInput = file_get_contents('php://input');
$decoded = json_decode($rawInput, true);

$response = [
    'raw_input' => $rawInput,
    'raw_input_length' => strlen($rawInput),
    'json_decode_result' => $decoded,
    'json_error' => json_last_error_msg(),
    'request_method' => $_SERVER['REQUEST_METHOD'],
    'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'NOT_SET',
    'php_version' => phpversion(),
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
