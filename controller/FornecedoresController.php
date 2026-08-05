<?php
require_once '../db/Database.php';
require_once '../model/FornecedoresModel.php';

class FornecedoresController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarFornecedores()
    {
        $fornecedoresModel = new FornecedoresModel($this->pdo);
        return $fornecedoresModel->listarFornecedores();
    }

    public function buscarPorId($id)
    {
        $fornecedoresModel = new FornecedoresModel($this->pdo);
        return $fornecedoresModel->buscarPorId($id);
    }

    public function buscarPorTermo($termo)
    {
        $fornecedoresModel = new FornecedoresModel($this->pdo);
        return $fornecedoresModel->buscarPorTermo($termo);
    }

    public function cadastrar($nome, $telefone, $cnpj, $email)
    {
        $fornecedoresModel = new FornecedoresModel($this->pdo);
        return $fornecedoresModel->cadastrar($nome, $telefone, $cnpj, $email);
    }

    public function editar($id, $nome, $telefone, $cnpj, $email)
    {
        $fornecedoresModel = new FornecedoresModel($this->pdo);
        return $fornecedoresModel->editar($id, $nome, $telefone, $cnpj, $email);
    }

    public function excluir($id)
    {
        $fornecedoresModel = new FornecedoresModel($this->pdo);
        return $fornecedoresModel->excluir($id);
    }
}
