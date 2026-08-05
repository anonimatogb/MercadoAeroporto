<?php
session_start();

require_once '../db/Database.php';
require_once '../controller/ProdutosController.php';

$ProdutosController = new ProdutosController($pdo);

$categoria = $_GET['categoria'] ?? null;

$categorias = $ProdutosController->buscarCategorias();
$produtos = $ProdutosController->buscarProdutos($categoria);
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$quantidade = 0;

foreach ($_SESSION['carrinho'] as $produto) {
    $quantidade += $produto['quantidade'];
}
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/index.css">
</head>

<body>
    <nav>
        <a href="index.php">Início</a>
        <a href="sobre.php">Sobre</a>
        <a href="contato.php">Contato</a>
        <a href="carrinho.php" class="carrinho">

            <i class="fa-solid fa-cart-shopping"></i>

            <?php if ($quantidade > 0): ?>

                <span class="badge"><?= $quantidade ?></span>

            <?php endif; ?>
        </a>
    </nav>
    
<div class="pesquisa">
    <input
        type="text"
        id="pesquisaProduto"
        placeholder="Pesquisar produto..."
    >
</div>

<h2>Produtos</h2>
<form method="GET" class="filtro">

    <select name="categoria">
        <option value="">Todas</option>

        <?php foreach($categorias as $cat): ?>

    <option value="<?= $cat['categoria'] ?>">
        <?= $cat['categoria'] ?>
    </option>

<?php endforeach; ?>

    </select>

    <button type="submit">Filtrar</button>

</form>

<div class="produtos">

    <?php foreach ($produtos as $produto): ?>

       <div class="card-produto">

    <img src="<?= $produto['img'] ?>" alt="<?= $produto['nome'] ?>">


    <div class="card-info">

        <h3>
            <?= $produto['nome'] ?>
        </h3>


        <p class="descricao">
            <?= $produto['descricao'] ?>
        </p>


        <p class="categoria">
            <?= $produto['categoria'] ?>
        </p>


        <p class="preco">
            R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
        </p>


        <form action="../funcao/adicionar_carrinho.php" method="POST">

            <input type="hidden" name="id" value="<?= $produto['id'] ?>">

            <input type="hidden" name="nome" value="<?= $produto['nome'] ?>">

            <input type="hidden" name="preco" value="<?= $produto['preco'] ?>">

            <input type="hidden" name="imagem" value="<?= $produto['img'] ?>">


            <button type="submit" class="btn-carrinho">

                <i class="fa-solid fa-cart-plus"></i>

                Adicionar

            </button>


        </form>

    </div>

</div>

    <?php endforeach; ?>

</div>
<footer>
    © Mercado Aeroporto

    <a href="../admin/login.php">
        <i class="fa-solid fa-lock"></i>
    </a>

</footer>
</body>

</html>
<script>
const pesquisa = document.getElementById("pesquisaProduto");

pesquisa.addEventListener("keyup", function () {

    let texto = this.value.toLowerCase();

    document.querySelectorAll(".card-produto").forEach(function(produto){

        let nome = produto.innerText.toLowerCase();

        if(nome.includes(texto)){
            produto.style.display = "";
        }else{
            produto.style.display = "none";
        }

    });

});
</script>