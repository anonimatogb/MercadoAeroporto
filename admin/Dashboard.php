<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

require_once '../db/Database.php';
require_once '../controller/VendasController.php';

$vendasController = new VendasController($pdo);
$dados = $vendasController->dadosDashboard();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>Dashboard</title>

<link rel="stylesheet" href="../css/dashboard.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="container">

    <aside>

        <h2>Mercado Aeroporto</h2>

        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>

<a href="produtos.php"><i class="fa-solid fa-box"></i> Produtos</a>

        <a href="fornecedores.php"><i class="fa-solid fa-truck-field"></i> Fornecedores</a>

        <a href="pedidos.php"><i class="fa-solid fa-cart-shopping"></i> Pedidos</a>


        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>

    </aside>

    <main>

        <h1>Dashboard</h1>

        <div class="cards">

            <div class="card">
                <i class="fa-solid fa-box"></i>
                <h2><?php echo $dados['totalItens']; ?></h2>
                <p>Itens vendidos do dia</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-cart-shopping"></i>
                <h2><?php echo $dados['totalPedidos']; ?></h2>
                <p>Total de pedidos do dia</p>
            </div>

            <div class="card">
                <i class="fa-solid fa-dollar-sign"></i>
                <h2>R$ <?php echo number_format($dados['faturamento'], 2, ',', '.'); ?></h2>
                <p>Faturamento do dia</p>
            </div>

</div>

        <div class="flex">
            <div class="pedidos">
                <h2>Últimos 10 pedidos</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Produto</th>
                            <th>Qtd</th>
                            <th>Data/Hora</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($dados['ultimosPedidos']) > 0): ?>
                            <?php foreach ($dados['ultimosPedidos'] as $pedido): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($pedido['pedido_id']); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['nome']); ?></td>
                                    <td><?php echo $pedido['quantidade']; ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($pedido['horario'])); ?></td>
                                    <td>R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5">Nenhum pedido registrado.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mais-vendidos">
                <h2>Produtos mais vendidos hoje</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Qtd</th>
                            <th>Faturamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($dados['maisVendidos']) > 0): ?>
                            <?php foreach ($dados['maisVendidos'] as $produto): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                                    <td><?php echo $produto['total_vendido']; ?></td>
                                    <td>R$ <?php echo number_format($produto['faturamento'], 2, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3">Nenhum produto vendido.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</div>

</body>

</html>
