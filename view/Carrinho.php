<?php
session_start();

$total = 0;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/carrinho.css">
</head>

<body>

    <h1>Meu carrinho</h1>

    <div class="carrinho-container">

        <?php if (empty($_SESSION['carrinho'])): ?>

            <h2>Seu carrinho está vazio</h2>

                       <a href="Index.php" class="btn-finalizar">
                        Voltar
                    </a>
              
          
        <?php else: ?>


            <?php foreach ($_SESSION['carrinho'] as $produto): ?>

                <?php
                $subtotal = $produto['preco'] * $produto['quantidade'];
                $total += $subtotal;
                ?>

                <div class="produto-carrinho">

                    <img src="<?= $produto['imagem'] ?>">

                    <div class="info">

                        <h3><?= $produto['nome'] ?></h3>

                        <p>
                            R$ <?= number_format($produto['preco'], 2, ",", ".") ?>
                        </p>


                        <div class="quantidade">

                            <a href="../funcao/diminuir_carrinho.php?id=<?= $produto['id'] ?>">
                                -
                            </a>

                            <span>
                                <?= $produto['quantidade'] ?>
                            </span>

                            <a href="../funcao/aumentar_carrinho.php?id=<?= $produto['id'] ?>">
                                +
                            </a>

                        </div>

                    </div>


                    <div class="subtotal">

                        R$
                        <?= number_format($subtotal, 2, ",", ".") ?>

                    </div>


                </div>


            <?php endforeach; ?>


            <div class="finalizar">

                <h2>
                    Total:
                    R$ <?= number_format($total, 2, ",", ".") ?>
                </h2>

                <button class="btn-finalizar" onclick="mostrarEndereco()">
                    Confirmar pedido
                </button>
                
                    <a href="Index.php" class="btn-limpar">
                        Voltar
                    </a>
                
            </div>

            <div id="formEndereco" style="display:none;">

                <h2>Endereço de entrega</h2>

                <form action="finalizar.php" method="POST">

                    <label>Rua:</label>
                    <input type="text" name="rua" required>


                    <label>Número:</label>
                    <input type="text" name="numero" required>


                    <label>Bairro:</label>
                    <input type="text" name="bairro" required>


                    <label>Complemento:</label>
                    <input type="text" name="complemento">


                    <button type="submit">
                        Enviar pedido
                    </button>

                </form>

            </div>


        <?php endif; ?>


    </div>
    <script>
        function mostrarEndereco() {

            document.getElementById("formEndereco").style.display = "block";

        }
    </script>

</body>

</html>