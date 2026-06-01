<?php
/**
 * Data Access Object para Serviços - ITO Hub
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Servico.php';


class ServicoDAO {
    private $pdo;

    public function __construct() {
        $this->pdo = conectarBanco();
    }

    private function pdoOrNull() {
        return $this->pdo ?: null;
    }

    public function listarTodos() {
        $pdo = $this->pdoOrNull();
        if (!$pdo) return [];

        $sql = "SELECT * FROM servicos ORDER BY nome ASC";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            $servicos = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $servicos[] = Servico::fromArray($row);
            }
            return $servicos;
        } catch (PDOException $e) {
            error_log("Erro ao listar serviços: " . $e->getMessage());
            return [];
        }
    }

    public function buscarPorId($id) {
        $pdo = $this->pdoOrNull();
        if (!$pdo) return null;

        $sql = "SELECT * FROM servicos WHERE id = :id";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? Servico::fromArray($row) : null;
        } catch (PDOException $e) {
            error_log("Erro ao buscar serviço: " . $e->getMessage());
            return null;
        }
    }

    public function buscarPorNome($nome) {
        $pdo = $this->pdoOrNull();
        if (!$pdo) return [];

        $sql = "SELECT * FROM servicos WHERE nome LIKE :nome ORDER BY nome ASC";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':nome', "%{$nome}%", PDO::PARAM_STR);
            $stmt->execute();

            $servicos = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $servicos[] = Servico::fromArray($row);
            }
            return $servicos;
        } catch (PDOException $e) {
            error_log("Erro ao buscar serviços: " . $e->getMessage());
            return [];
        }
    }

    public function inserir($servico) {
        $pdo = $this->pdoOrNull();
        if (!$pdo) return false;

        $sql = "INSERT INTO servicos (nome, descricao, requisitos, passos, created_at)
                VALUES (:nome, :descricao, :requisitos, :passos, NOW())";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':nome', $servico->getNome(), PDO::PARAM_STR);
            $stmt->bindValue(':descricao', $servico->getDescricao(), PDO::PARAM_STR);
            $stmt->bindValue(':requisitos', $servico->getRequisitos(), PDO::PARAM_STR);
            $stmt->bindValue(':passos', $servico->getPassos(), PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao inserir serviço: " . $e->getMessage());
            return false;
        }
    }

    public function atualizar($servico) {
        $pdo = $this->pdoOrNull();
        if (!$pdo) return false;

        $sql = "UPDATE servicos
                SET nome = :nome, descricao = :descricao,
                    requisitos = :requisitos, passos = :passos
                WHERE id = :id";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $servico->getId(), PDO::PARAM_INT);
            $stmt->bindValue(':nome', $servico->getNome(), PDO::PARAM_STR);
            $stmt->bindValue(':descricao', $servico->getDescricao(), PDO::PARAM_STR);
            $stmt->bindValue(':requisitos', $servico->getRequisitos(), PDO::PARAM_STR);
            $stmt->bindValue(':passos', $servico->getPassos(), PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar serviço: " . $e->getMessage());
            return false;
        }
    }

    public function excluir($id) {
        $pdo = $this->pdoOrNull();
        if (!$pdo) return false;

        $sql = "DELETE FROM servicos WHERE id = :id";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao excluir serviço: " . $e->getMessage());
            return false;
        }
    }

    public function contar() {
        $pdo = $this->pdoOrNull();
        if (!$pdo) return 0;

        $sql = "SELECT COUNT(*) as total FROM servicos";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($row['total'] ?? 0);
        } catch (PDOException $e) {
            error_log("Erro ao contar serviços: " . $e->getMessage());
            return 0;
        }
    }
}
