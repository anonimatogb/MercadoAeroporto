<?php

session_start();

require_once '../db/Database.php';
require_once '../controller/VendasController.php';


$endereco = $_POST['rua'] . ", "
          . $_POST['numero'] . " - "
          . $_POST['bairro'] . " "
          . $_POST['complemento'];


$vendasController = new VendasController($pdo);


$pedido_id = $vendasController->finalizarVenda(
    $_SESSION['carrinho'],
    $endereco
);


unset($_SESSION['carrinho']);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido confirmado</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/finalizar.css">
</head>

<body>

    <div class="confirmacao-container">

        <div class="icone-sucesso">
            <i class="fa-solid fa-check"></i>
        </div>

        <h1>Pedido realizado com sucesso!</h1>

        <p class="pedido-numero">
            Número do pedido: <strong>#<?= $pedido_id ?></strong>
        </p>

        <p class="endereco">
            <i class="fa-solid fa-location-dot"></i>
            <?= htmlspecialchars($endereco) ?>
        </p>

        <a href="index.php" class="btn-voltar">Voltar para a loja</a>

    </div>

</body>

</html>