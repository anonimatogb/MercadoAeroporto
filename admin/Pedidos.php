<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

require_once '../db/Database.php';
require_once '../controller/VendasController.php';
require_once '../controller/ProdutosController.php';

$vendasController = new VendasController($pdo);
$produtosController = new ProdutosController($pdo);

$mensagem = '';
$erro = '';

// ---- Ações de CRUD ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $acao = $_POST['acao'] ?? '';

    if ($acao === 'cadastrar') {
        $produto_id = (int) ($_POST['produto_id'] ?? 0);
        $quantidade = (int) ($_POST['quantidade'] ?? 0);
        $horario    = $_POST['horario'] ?? date('Y-m-d H:i:s');
        $endereco   = trim($_POST['endereco'] ?? '');

        // Busca produto para obter nome e calcular total
        $produto = $produtosController->buscarPorId($produto_id);

        if ($produto && $quantidade > 0) {
            $nome  = $produto['nome'];
            $total = $produto['preco'] * $quantidade;

            $vendasController->cadastrarVenda($produto_id, $nome, $quantidade, $horario, $endereco, $total);
            $mensagem = 'Compra cadastrada com sucesso!';
        } else {
            $erro = 'Selecione um produto válido e informe a quantidade.';
        }
    }

    if ($acao === 'editar') {
        $id         = (int) ($_POST['id'] ?? 0);
        $produto_id = (int) ($_POST['produto_id'] ?? 0);
        $quantidade = (int) ($_POST['quantidade'] ?? 0);
        $horario    = $_POST['horario'] ?? date('Y-m-d H:i:s');
        $endereco   = trim($_POST['endereco'] ?? '');

        $produto = $produtosController->buscarPorId($produto_id);

        if ($id > 0 && $produto && $quantidade > 0) {
            $nome  = $produto['nome'];
            $total = $produto['preco'] * $quantidade;

            $vendasController->editarVenda($id, $produto_id, $nome, $quantidade, $horario, $endereco, $total);
            $mensagem = 'Compra atualizada com sucesso!';
        } else {
            $erro = 'Dados inválidos para edição.';
        }
    }
}

// Ação de excluir via GET
if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {
    $vendasController->excluirVenda((int) $_GET['excluir']);
    $mensagem = 'Compra excluída com sucesso!';
}

// Venda em edição
$vendaEdicao = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $vendaEdicao = $vendasController->buscarVenda((int) $_GET['editar']);
}

$produtos = $produtosController->listarProdutos();

// Listagem (com busca por palavra-chave)
$termoBusca = trim($_GET['busca'] ?? '');
if ($termoBusca !== '') {
    $vendas = $vendasController->buscarPorTermo($termoBusca);
} else {
    $vendas = $vendasController->listarVendas();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/admin-pedidos.css">
</head>
<body>
<div class="container">

    <aside>
        <h2>Mercado Aeroporto</h2>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="produtos.php"><i class="fa-solid fa-box"></i> Produtos</a>
<a href="fornecedores.php"><i class="fa-solid fa-truck-field"></i> Fornecedores</a>
        <a href="pedidos.php" class="ativo"><i class="fa-solid fa-cart-shopping"></i> Pedidos</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
    </aside>

    <main>
        <h1>Pedidos / Compras</h1>

        <?php if ($mensagem): ?>
            <div class="alert alert-sucesso"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="alert alert-erro"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <!-- Formulário de cadastro / edição -->
        <div class="card-form">
            <h2><?php echo $vendaEdicao ? 'Editar Compra' : 'Cadastrar Compra'; ?></h2>

            <form method="POST">
                <?php if ($vendaEdicao): ?>
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id" value="<?php echo $vendaEdicao['id']; ?>">
                <?php else: ?>
                    <input type="hidden" name="acao" value="cadastrar">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Produto *</label>
                        <select name="produto_id" required>
                            <option value="">Selecione...</option>
                            <?php foreach ($produtos as $produto): ?>
                                <option value="<?php echo $produto['id']; ?>"
                                    <?php echo ($vendaEdicao && $vendaEdicao['produto_id'] == $produto['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($produto['nome']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Quantidade *</label>
                        <input type="number" min="1" name="quantidade" value="<?php echo $vendaEdicao ? $vendaEdicao['quantidade'] : '1'; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Data/Hora</label>
                        <input type="datetime-local" name="horario"
                               value="<?php echo $vendaEdicao ? date('Y-m-d\TH:i', strtotime($vendaEdicao['horario'])) : date('Y-m-d\TH:i'); ?>">
                    </div>

                    <div class="form-group">
                        <label>Endereço</label>
                        <input type="text" name="endereco" value="<?php echo $vendaEdicao ? htmlspecialchars($vendaEdicao['endereco']) : ''; ?>" placeholder="Endereço de entrega">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-salvar">
                        <i class="fa-solid fa-save"></i>
                        <?php echo $vendaEdicao ? 'Atualizar' : 'Cadastrar'; ?>
                    </button>

                    <?php if ($vendaEdicao): ?>
                        <a href="pedidos.php" class="btn btn-cancelar">
                            <i class="fa-solid fa-xmark"></i> Cancelar
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
  <div class="busca-wrapper">
            <form method="GET" action="pedidos.php">
                <input type="text" name="busca" value="<?php echo htmlspecialchars($termoBusca); ?>" placeholder="Pesquisar por nome do produto ou endereço...">
                <button type="submit" class="btn btn-buscar">
                    <i class="fa-solid fa-magnifying-glass"></i> Buscar
                </button>
                <?php if ($termoBusca !== ''): ?>
                    <a href="pedidos.php" class="btn btn-cancelar">
                        <i class="fa-solid fa-xmark"></i> Limpar
                    </a>
                <?php endif; ?>
            </form>
        </div>
        <!-- Lista de compras -->
        <div class="tabela-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pedido</th>
                        <th>Produto</th>
                        <th>Qtd</th>
                        <th>Data/Hora</th>
                        <th>Endereço</th>
                        <th>Total</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($vendas) > 0): ?>
                        <?php foreach ($vendas as $venda): ?>
                            <tr>
                                <td><?php echo $venda['id']; ?></td>
                                <td><?php echo htmlspecialchars($venda['pedido_id']); ?></td>
                                <td><?php echo htmlspecialchars($venda['nome']); ?></td>
                                <td><?php echo $venda['quantidade']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($venda['horario'])); ?></td>
                                <td><?php echo htmlspecialchars($venda['endereco']); ?></td>
                                <td>R$ <?php echo number_format($venda['total'], 2, ',', '.'); ?></td>
                                <td class="acoes">
                                    <a href="pedidos.php?editar=<?php echo $venda['id']; ?>" class="btn btn-editar" title="Editar">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="pedidos.php?excluir=<?php echo $venda['id']; ?>" class="btn btn-excluir" title="Excluir"
                                       onclick="return confirm('Tem certeza que deseja excluir esta compra?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8">Nenhuma compra registrada.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <a href="backup_vendas.php" class="btn-backup">

<i class="fa-solid fa-download"></i>

Backup das vendas

</a>
    </main>
</div>
</body>
</html>
