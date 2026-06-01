<?php
/**
 * PopularCodesAPI.php
 * CRUD simples para “Códigos Populares” extraídos do Chat.
 *
 * Endpoint:
 *  - GET?buscar=termo  -> retorna itens (max 30)
 *  - GET?id=ID        -> retorna item por id
 *  - POST {titulo,codigo,tema,tipo?} -> upsert (normaliza por hash)
 */

require_once __DIR__ . '/config.php';

setHeaders();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $buscar = isset($_GET['buscar']) ? trim((string)$_GET['buscar']) : '';

        try {
            $pdo = conectarBanco();
            if (!$pdo) {
                resposta(false, 'DB indisponível', null, 500);
            }

            if ($id > 0) {
                $stmt = $pdo->prepare('SELECT id, titulo, tema, codigo, hash, created_at, usos FROM codigos_populares WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($row) {
                    resposta(true, 'OK', $row);
                }
                resposta(false, 'Item não encontrado', null, 404);
            }

            if ($buscar !== '') {
                $like = '%' . $buscar . '%';
                $stmt = $pdo->prepare('SELECT id, titulo, tema, codigo, hash, created_at, usos FROM codigos_populares WHERE titulo LIKE :q OR tema LIKE :q ORDER BY usos DESC, created_at DESC LIMIT 30');
                $stmt->execute([':q' => $like]);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                resposta(true, 'Resultados', $rows);
            }

            $stmt = $pdo->query('SELECT id, titulo, tema, codigo, hash, created_at, usos FROM codigos_populares ORDER BY usos DESC, created_at DESC LIMIT 30');
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            resposta(true, 'OK', $rows);
        } catch (PDOException $e) {
            error_log('PopularCodesAPI DB error: ' . $e->getMessage());
            resposta(false, 'DB error', null, 500);
        }
        break;

    case 'POST':
        $dados = json_decode(file_get_contents('php://input'), true);
        if (!$dados) {
            resposta(false, 'Body JSON inválido', null, 400);
        }

        $titulo = trim((string)($dados['titulo'] ?? ''));
        $codigo = (string)($dados['codigo'] ?? '');
        $tema = trim((string)($dados['tema'] ?? ''));

        if ($codigo === '' || $titulo === '') {
            resposta(false, 'titulo e codigo são obrigatórios', null, 400);
        }

        // Tema opcional; fallback pelo titulo.
        if ($tema === '') {
            $tema = $titulo;
        }

        // Hash pra deduplicar
        $hash = hash('sha256', $tema . '::' . $codigo);

        try {
            $pdo = conectarBanco();
            if (!$pdo) {
                resposta(false, 'DB indisponível', null, 500);
            }

            // Upsert: incrementa usos quando hash já existe.
            $stmt = $pdo->prepare('INSERT INTO codigos_populares (titulo, tema, codigo, hash, usos, created_at)
                VALUES (:titulo, :tema, :codigo, :hash, 1, NOW())
                ON DUPLICATE KEY UPDATE usos = usos + 1, titulo = VALUES(titulo), tema = VALUES(tema), codigo = VALUES(codigo)');

            $ok = $stmt->execute([
                ':titulo' => $titulo,
                ':tema' => $tema,
                ':codigo' => $codigo,
                ':hash' => $hash,
            ]);

            if ($ok) {
                resposta(true, 'Salvo/atualizado', ['hash' => $hash], 200);
            }

            resposta(false, 'Falha ao salvar', null, 500);
        } catch (PDOException $e) {
            error_log('PopularCodesAPI save error: ' . $e->getMessage());
            resposta(false, 'DB error', null, 500);
        }

        break;

    default:
        resposta(false, 'Método não permitido', null, 405);
}

function resposta($sucesso, $mensagem, $dados = null, $codigo = 200) {
    http_response_code($codigo);
    echo json_encode([
        'sucesso' => $sucesso,
        'mensagem' => $mensagem,
        'dados' => $dados,
        'timestamp' => date('Y-m-d H:i:s'),
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

