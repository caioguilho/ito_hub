<?php
// Verificar se a variável de ambiente foi carregada
$envKey = getenv('OPENAI_API_KEY');

header("Content-Type: application/json; charset=utf-8");

$response = [
    'env_key_exists' => $envKey !== false && !empty($envKey),
    'env_key_length' => $envKey ? strlen($envKey) : 0,
    'env_key_preview' => $envKey ? substr($envKey, 0, 20) . '...' : 'NOT_SET',
    'php_version' => phpversion(),
];

echo json_encode($response, JSON_PRETTY_PRINT);
?>
