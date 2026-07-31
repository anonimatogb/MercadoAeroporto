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
}