<?php
/**
 * Modelo de Serviço Público - Cidadão Fácil
 * 
 * Esta classe representa a entidade 'servico' no banco de dados.
 * Contém métodos para CRUD (Create, Read, Update, Delete).
 * 
 * @author Cidadão Fácil
 * @version 1.0.0
 */
class Servico {
    private $id;
    private $nome;
    private $descricao;
    private $requisitos;
    private $passos;
    private $createdAt;

    /**
     * Construtor padrão.
     */
    public function __construct() {
    }

    /**
     * Construtor com parâmetros.
     * 
     * @param string $nome      Nome do serviço
     * @param string $descricao Descrição do serviço
     * @param string $requisitos Requisitos necessários
     * @param string $passos    Passo a passo
     */
    public function __constructWithParams($nome, $descricao, $requisitos, $passos) {
        $this->nome = $nome;
        $this->descricao = $descricao;
        $this->requisitos = $requisitos;
        $this->passos = $passos;
    }

    // Getters e Setters

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getDescricao() {
        return $this->descricao;
    }

    public function setDescricao($descricao) {
        $this->descricao = $descricao;
    }

    public function getRequisitos() {
        return $this->requisitos;
    }

    public function setRequisitos($requisitos) {
        $this->requisitos = $requisitos;
    }

    public function getPassos() {
        return $this->passos;
    }

    public function setPassos($passos) {
        $this->passos = $passos;
    }

    public function getCreatedAt() {
        return $this->createdAt;
    }

    public function setCreatedAt($createdAt) {
        $this->createdAt = $createdAt;
    }

    /**
     * Converte o objeto para array associativo.
     * 
     * @return array Array com os dados do serviço
     */
    public function toArray() {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'requisitos' => $this->requisitos,
            'passos' => $this->passos,
            'createdAt' => $this->createdAt
        ];
    }

    /**
     * Cria um objeto Servico a partir de um array.
     * 
     * @param array $data Array com os dados do serviço
     * @return Servico Objeto Servico
     */
    public static function fromArray($data) {
        $servico = new Servico();
        
        if (isset($data['id'])) {
            $servico->setId($data['id']);
        }
        if (isset($data['nome'])) {
            $servico->setNome($data['nome']);
        }
        if (isset($data['descricao'])) {
            $servico->setDescricao($data['descricao']);
        }
        if (isset($data['requisitos'])) {
            $servico->setRequisitos($data['requisitos']);
        }
        if (isset($data['passos'])) {
            $servico->setPassos($data['passos']);
        }
        // Compatibilidade com schema_fixed.sql (created_at no banco) e payloads já existentes (createdAt)
        if (isset($data['created_at'])) {
            $servico->setCreatedAt($data['created_at']);
        } elseif (isset($data['createdAt'])) {
            $servico->setCreatedAt($data['createdAt']);
        }

        
        return $servico;
    }

    /**
     * Retorna uma representação em string do objeto.
     * 
     * @return string
     */
    public function __toString() {
        return "Servico: {$this->nome} (ID: {$this->id})";
    }
}
