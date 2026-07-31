<?php

class VendasModel
{
    private $pdo;


    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


   public function salvarVenda($pedido_id, $produto, $endereco)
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

}