<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ito_hub;user=root;password=');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query('SELECT id, nome, passos FROM servicos');
    $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Found " . count($servicos) . " servicos:\n";
    foreach ($servicos as $servico) {
        echo "ID: {$servico['id']}, Nome: {$servico['nome']}\n";
        echo "Passos: " . substr($servico['passos'], 0, 100) . "...\n";
        echo "---\n";
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
?>