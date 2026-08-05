<?php

class ProdutosModel
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    public function listarProdutos()
    {
        $sql = "SELECT * FROM produtos";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function buscarProdutos($categoria = null)
    {
        if ($categoria) {

            $sql = "SELECT * FROM produtos WHERE categoria = ?";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$categoria]);

        } else {

            $sql = "SELECT * FROM produtos";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


public function buscarCategorias()
    {
        $sql = "SELECT DISTINCT categoria
                FROM produtos
                ORDER BY categoria";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM produtos WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function cadastrar($nome, $descricao, $categoria, $preco, $img)
    {
        $sql = "INSERT INTO produtos (nome, descricao, categoria, preco, img)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$nome, $descricao, $categoria, $preco, $img]);
    }


    public function editar($id, $nome, $descricao, $categoria, $preco, $img)
    {
        $sql = "UPDATE produtos
                SET nome = ?, descricao = ?, categoria = ?, preco = ?, img = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$nome, $descricao, $categoria, $preco, $img, $id]);
    }


    public function excluir($id)
    {
        $sql = "DELETE FROM produtos WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$id]);
    }
}
