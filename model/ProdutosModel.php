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
        $sql = "SELECT p.*, f.nome AS fornecedor_nome
                FROM produtos p
                LEFT JOIN fornecedores f ON f.id = p.fornecedor_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function buscarProdutos($categoria = null)
    {
        $sql = "SELECT produtos.*, fornecedores.nome AS fornecedor_nome
                FROM produtos
                LEFT JOIN fornecedores ON fornecedores.id = produtos.fornecedor_id";

        $params = [];

        if ($categoria) {
            $sql .= " WHERE produtos.categoria = ?";
            $params[] = $categoria;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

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
        $sql = "SELECT produtos.*, fornecedores.nome AS fornecedor_nome
                FROM produtos 
                LEFT JOIN fornecedores ON fornecedores.id = produtos.fornecedor_id
                WHERE produtos.id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function cadastrar($nome, $descricao, $categoria, $preco, $img, $fornecedor_id)
    {
        $sql = "INSERT INTO produtos (nome, descricao, categoria, preco, img, fornecedor_id)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$nome, $descricao, $categoria, $preco, $img, $fornecedor_id]);
    }


    public function editar($id, $nome, $descricao, $categoria, $preco, $img, $fornecedor_id)
    {
        $sql = "UPDATE produtos
                SET nome = ?, descricao = ?, categoria = ?, preco = ?, img = ?, fornecedor_id = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$nome, $descricao, $categoria, $preco, $img, $fornecedor_id, $id]);
    }

 public function buscarPorTermo($termo)
    {
        $sql = "SELECT * FROM produtos
                WHERE nome LIKE ?
                   OR descricao LIKE ?
                ORDER BY nome";

        $stmt = $this->pdo->prepare($sql);
        $like = '%' . $termo . '%';
        $stmt->execute([$like, $like]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function excluir($id)
    {
        $sql = "DELETE FROM produtos WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$id]);
    }
}
