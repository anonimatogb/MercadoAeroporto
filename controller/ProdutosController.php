<?php
require_once '../db/Database.php';
require_once '../model/ProdutosModel.php';
class ProdutosController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarProdutos()
    {
        $produtosModel = new ProdutosModel($this->pdo);
        return $produtosModel->listarProdutos();
    }
    public function buscarProdutos($categoria = null)
    {
        $produtosModel = new ProdutosModel($this->pdo);
        return $produtosModel->buscarProdutos($categoria);
    }
    public function buscarCategorias()
{
    $produtosModel = new ProdutosModel($this->pdo);
    return $produtosModel->buscarCategorias();
}
}
