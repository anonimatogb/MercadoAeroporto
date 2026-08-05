<?php

class FornecedoresModel
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarFornecedores()
    {
        $sql = "SELECT * FROM fornecedores ORDER BY nome";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM fornecedores WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPorTermo($termo)
    {
        $sql = "SELECT * FROM fornecedores
                WHERE nome LIKE ?
                   OR telefone LIKE ?
                   OR cnpj LIKE ?
                   OR email LIKE ?
                ORDER BY nome";

        $stmt = $this->pdo->prepare($sql);
        $like = '%' . $termo . '%';
        $stmt->execute([$like, $like, $like, $like]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cadastrar($nome, $telefone, $cnpj, $email)
    {
        $sql = "INSERT INTO fornecedores (nome, telefone, cnpj, email)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$nome, $telefone, $cnpj, $email]);
    }

    public function editar($id, $nome, $telefone, $cnpj, $email)
    {
        $sql = "UPDATE fornecedores
                SET nome = ?, telefone = ?, cnpj = ?, email = ?
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$nome, $telefone, $cnpj, $email, $id]);
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM fornecedores WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$id]);
    }
}
