<?php
/**
 * Configuração do Banco de Dados - Cidadão Fácil
 * 
 * Este arquivo contém as configurações de conexão
 * com o banco de dados MySQL.
 * 
 * @author Cidadão Fácil
 * @version 1.0.0
 */

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'ito_hub');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Defina a chave via variável de ambiente (no Windows, por exemplo: setx OPENAI_API_KEY "...")
$envKey = getenv('OPENAI_API_KEY');
define('OPENAI_API_KEY', ($envKey !== false && trim($envKey) !== '') ? trim($envKey) : '');

// Não deixe segredo hardcoded no repositório.



/**
 * Modelo e base URL do provider.
 * Ajuste apenas quando for usar um ambiente com IA habilitada.
 */
// define('OPENAI_MODEL', 'gpt-4o-mini');
define('OPENAI_MODEL', 'poolside/laguna-xs.2:free');

// Provider base URL (OpenRouter padrão)
// Ex.: https://openrouter.ai/api/v1
define('OPENAI_BASE_URL', 'https://openrouter.ai/api/v1');





/**
 * Estabelece conexão com o banco de dados.
 * 
 * @return PDO|null Objeto de conexão ou null em caso de erro
 */
function conectarBanco() {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        error_log('config.php conectarBanco error: ' . $e->getMessage());
        return null;
    }
}

/**
 * Retorna headers para API REST.
 */
function setHeaders() {
    header("Content-Type: application/json; charset=utf-8");
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

    // Tratar pré-flight
    if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}
