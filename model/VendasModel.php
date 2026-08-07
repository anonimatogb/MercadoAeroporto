<?php

class VendasModel
{
    private $pdo;


    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


   public function cadastrar($pedido_id, $produto, $endereco)
{
    $sql = "INSERT INTO vendas
    (produto_id, pedido_id, nome, quantidade, horario, endereco, total)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $this->pdo->prepare($sql);

return $stmt->execute([
        $produto['id'],
        $pedido_id,
        $produto['nome'],
        $produto['quantidade'],
        date('Y-m-d H:i:s'),
        $endereco,
        $produto['preco'] * $produto['quantidade']
    ]);
}


    // Total de itens vendidos (soma das quantidades)
    public function totalItensVendidos()
    {
        $sql = "SELECT COALESCE(SUM(quantidade), 0) AS total
                FROM vendas WHERE DATE(horario) = CURDATE()";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }


    // Total de pedidos (pedido_id distintos)
    public function totalPedidos()
    {
        $sql = "SELECT COUNT(DISTINCT pedido_id) AS total
                FROM vendas WHERE DATE(horario) = CURDATE()";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }


    // Faturamento total
    public function faturamentoTotal()
    {
        $sql = "SELECT COALESCE(SUM(total), 0) AS total 
                FROM vendas WHERE DATE(horario) = CURDATE()";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return (float) $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

     public function buscarPorTermo($termo)
    {
        $sql = "SELECT * FROM vendas
                WHERE nome LIKE ?
                   OR endereco LIKE ?
                ORDER BY nome";

        $stmt = $this->pdo->prepare($sql);
        $like = '%' . $termo . '%';
        $stmt->execute([$like, $like]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Últimos 10 pedidos
    public function ultimosPedidos($limite = 10)
    {
        $sql = "SELECT pedido_id, nome, quantidade, horario, endereco, total
                FROM vendas WHERE DATE(horario) <= CURDATE()
                ORDER BY horario DESC
                LIMIT :limite ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limite', (int) $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Produtos mais vendidos
    public function produtosMaisVendidos($limite = 5)
    {
        $sql = "SELECT produto_id, nome, SUM(quantidade) AS total_vendido,
                       SUM(total) AS faturamento
                FROM vendas WHERE DATE(horario) = CURDATE()
                GROUP BY produto_id, nome
                ORDER BY total_vendido DESC
                LIMIT :limite";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limite', (int) $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


// Lista todas as vendas (compras) registradas
    public function listarVendas()
    {
        $sql = "SELECT vendas.*, produtos.nome AS nome_produto
                FROM vendas 
                LEFT JOIN produtos  ON produtos.id = vendas.produto_id
                ORDER BY vendas.horario DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Busca uma venda pelo id
    public function buscarVenda($id)
    {
        $sql = "SELECT * FROM vendas WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // Cadastra uma compra (venda) manualmente
    public function cadastrarVenda($produto_id, $nome, $quantidade, $horario, $endereco, $total)
    {
        $pedido_id = uniqid();

        $sql = "INSERT INTO vendas
                (produto_id, pedido_id, nome, quantidade, horario, endereco, total)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$produto_id, $pedido_id, $nome, $quantidade, $horario, $endereco, $total]);
    }


    // Edita uma compra (venda)
    public function editarVenda($id, $produto_id, $nome, $quantidade, $horario, $endereco, $total)
    {
        $sql = "UPDATE vendas
                SET produto_id = ?, nome = ?, quantidade = ?, horario = ?, endereco = ?, total = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$produto_id, $nome, $quantidade, $horario, $endereco, $total, $id]);
    }


    // Exclui uma compra (venda)
    public function excluirVenda($id)
    {
        $sql = "DELETE FROM vendas WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$id]);
    }

}
