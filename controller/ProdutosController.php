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

    public function buscarPorId($id)
    {
        $produtosModel = new ProdutosModel($this->pdo);
        return $produtosModel->buscarPorId($id);
    }

    public function cadastrar($nome, $descricao, $categoria, $preco, $img, $fornecedor_id)
    {
        $produtosModel = new ProdutosModel($this->pdo);
        return $produtosModel->cadastrar($nome, $descricao, $categoria, $preco, $img, $fornecedor_id);
    }

    public function editar($id, $nome, $descricao, $categoria, $preco, $img, $fornecedor_id)
    {
        $produtosModel = new ProdutosModel($this->pdo);
        return $produtosModel->editar($id, $nome, $descricao, $categoria, $preco, $img, $fornecedor_id);
    }

    public function excluir($id)
    {
        $produtosModel = new ProdutosModel($this->pdo);
        return $produtosModel->excluir($id);
    }

    public function buscarPorTermo($termo)
    {
        $produtosModel = new ProdutosModel($this->pdo);
        return $produtosModel->buscarPorTermo($termo);
    }
}
