<?php
/**
 * ITO Hub - ServicoAPI.php
 * API para listar/buscar serviços IoT/robótica
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/ServicoDAO.php';


setHeaders();

$method = $_SERVER['REQUEST_METHOD'];
$servicoDao = new ServicoDAO();

switch ($method) {
    case 'GET':
        $busca = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id > 0) {
            $servico = $servicoDao->buscarPorId($id);
            if ($servico) {
                resposta(true, "Serviço encontrado", $servico->toArray());
            } else {
                resposta(false, "Serviço não encontrado", null, 404);
            }
            break;
        }

        if ($busca !== '') {
            $servicos = $servicoDao->buscarPorNome($busca);

            // Mantém compatível com o front: limitar resultados
            $servicos = array_slice($servicos, 0, 20);
            $payload = array_map(static fn($s) => $s->toArray(), $servicos);

            resposta(true, "Resultados da busca", $payload);
            break;
        }

        // Lista todos (destaque) — manter limite
        $servicos = $servicoDao->listarTodos();
        $servicos = array_slice($servicos, 0, 12);
        $payload = array_map(static fn($s) => $s->toArray(), $servicos);

        resposta(true, "Serviços disponíveis", $payload);
        break;

    default:
        resposta(false, "Método não permitido", null, 405);
        break;
}

function resposta($sucesso, $mensagem, $dados = null, $codigo = 200) {
    http_response_code($codigo);
    $res = [
        'sucesso' => $sucesso,
        'mensagem' => $mensagem,
        'dados' => $dados,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
