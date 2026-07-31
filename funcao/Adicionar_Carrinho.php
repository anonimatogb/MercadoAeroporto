<?php
session_start();

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$id = $_POST['id'];

if (isset($_SESSION['carrinho'][$id])) {

    $_SESSION['carrinho'][$id]['quantidade']++;

} else {

    $_SESSION['carrinho'][$id] = [
        "id" => $_POST['id'],
        "nome" => $_POST['nome'],
        "preco" => $_POST['preco'],
        "imagem" => $_POST['imagem'],
        "quantidade" => 1
    ];

}

header("Location: ../view/Index.php");
exit;