<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

require_once '../db/Database.php';
require_once '../controller/ProdutosController.php';
require_once '../controller/FornecedoresController.php';

$produtosController = new ProdutosController($pdo);
$fornecedoresController = new FornecedoresController($pdo);

$mensagem = '';
$erro = '';

// ---- Ações de CRUD ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $acao = $_POST['acao'] ?? '';

    if ($acao === 'cadastrar') {
        $nome         = trim($_POST['nome'] ?? '');
        $descricao    = trim($_POST['descricao'] ?? '');
        $categoria    = trim($_POST['categoria'] ?? '');
        $preco        = (float) ($_POST['preco'] ?? 0);
        $img          = trim($_POST['img'] ?? '');
        $fornecedorId = (int) ($_POST['fornecedor_id'] ?? 0);

        if ($nome !== '' && $preco > 0 && $fornecedorId > 0) {
            $produtosController->cadastrar($nome, $descricao, $categoria, $preco, $img, $fornecedorId);
            $mensagem = 'Produto cadastrado com sucesso!';
        } else {
            $erro = 'Preencha os campos obrigatórios (nome, preço e fornecedor).';
        }
    }

    if ($acao === 'editar') {
        $id           = (int) ($_POST['id'] ?? 0);
        $nome         = trim($_POST['nome'] ?? '');
        $descricao    = trim($_POST['descricao'] ?? '');
        $categoria    = trim($_POST['categoria'] ?? '');
        $preco        = (float) ($_POST['preco'] ?? 0);
        $img          = trim($_POST['img'] ?? '');
        $fornecedorId = (int) ($_POST['fornecedor_id'] ?? 0);

        if ($id > 0 && $nome !== '' && $preco > 0 && $fornecedorId > 0) {
            $produtosController->editar($id, $nome, $descricao, $categoria, $preco, $img, $fornecedorId);
            $mensagem = 'Produto atualizado com sucesso!';
        } else {
            $erro = 'Dados inválidos para edição.';
        }
    }
}

// Ação de excluir via GET (com confirmação via link)
if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {
    $produtosController->excluir((int) $_GET['excluir']);
    $mensagem = 'Produto excluído com sucesso!';
}

// Produto em edição
$produtoEdicao = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $produtoEdicao = $produtosController->buscarPorId((int) $_GET['editar']);
}

$produtos = $produtosController->listarProdutos();
$fornecedores = $fornecedoresController->listarFornecedores();

// Listagem (com busca por palavra-chave)
$termoBusca = trim($_GET['busca'] ?? '');
if ($termoBusca !== '') {
    $produtos = $produtosController->buscarPorTermo($termoBusca);
} else {
    $produtos = $produtosController->listarProdutos();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/admin-produtos.css">
</head>
<body>
<div class="container">

    <aside>
        <h2>Mercado Aeroporto</h2>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
<a href="produtos.php" class="ativo"><i class="fa-solid fa-box"></i> Produtos</a>
        <a href="fornecedores.php"><i class="fa-solid fa-truck-field"></i> Fornecedores</a>
        <a href="pedidos.php"><i class="fa-solid fa-cart-shopping"></i> Pedidos</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
    </aside>

    <main>
        <h1>Produtos</h1>

        <?php if ($mensagem): ?>
            <div class="alert alert-sucesso"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="alert alert-erro"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <!-- Formulário de cadastro / edição -->
        <div class="card-form">
            <h2><?php echo $produtoEdicao ? 'Editar Produto' : 'Cadastrar Produto'; ?></h2>

            <form method="POST">
                <?php if ($produtoEdicao): ?>
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id" value="<?php echo $produtoEdicao['id']; ?>">
                <?php else: ?>
                    <input type="hidden" name="acao" value="cadastrar">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nome *</label>
                        <input type="text" name="nome" value="<?php echo $produtoEdicao ? htmlspecialchars($produtoEdicao['nome']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Categoria *</label>
                        <input type="text" name="categoria" value="<?php echo $produtoEdicao ? htmlspecialchars($produtoEdicao['categoria']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Preço (R$) *</label>
                        <input type="number" step="0.01" min="0" name="preco" value="<?php echo $produtoEdicao ? $produtoEdicao['preco'] : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>URL da Imagem</label>
                        <input type="text" name="img" value="<?php echo $produtoEdicao ? htmlspecialchars($produtoEdicao['img']) : ''; ?>" placeholder="https://...">
                    </div>

                    <div class="form-group">
                        <label>Fornecedor *</label>
                        <select name="fornecedor_id" required>
                            <option value="">Selecione um fornecedor...</option>
                            <?php foreach ($fornecedores as $fornecedor): ?>
                                <option value="<?php echo $fornecedor['id']; ?>"
                                    <?php echo ($produtoEdicao && (int) $produtoEdicao['fornecedor_id'] === (int) $fornecedor['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($fornecedor['nome']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Descrição</label>
                        <textarea name="descricao" rows="2"><?php echo $produtoEdicao ? htmlspecialchars($produtoEdicao['descricao']) : ''; ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-salvar">
                        <i class="fa-solid fa-save"></i>
                        <?php echo $produtoEdicao ? 'Atualizar' : 'Cadastrar'; ?>
                    </button>

                    <?php if ($produtoEdicao): ?>
                        <a href="produtos.php" class="btn btn-cancelar">
                            <i class="fa-solid fa-xmark"></i> Cancelar
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
<div class="busca-wrapper">
            <form method="GET" action="pedidos.php">
                <input type="text" name="busca" value="<?php echo htmlspecialchars($termoBusca); ?>" placeholder="Pesquisar por nome do produto ou descrição...">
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
        <!-- Lista de produtos -->
        <div class="tabela-wrapper">
            <table>
                <thead>
<tr>
                        <th>ID</th>
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Fornecedor</th>
                        <th>Preço</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($produtos) > 0): ?>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?php echo $produto['id']; ?></td>
                                <td>
                                    <img src="<?php echo htmlspecialchars($produto['img']); ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>" class="thumb">
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($produto['nome']); ?></strong>
                                    <br>
                                    <small><?php echo htmlspecialchars($produto['descricao']); ?></small>
                                </td>
<td><?php echo htmlspecialchars($produto['categoria']); ?></td>
                                <td><?php echo htmlspecialchars($produto['fornecedor_nome'] ?? ''); ?></td>
                                <td>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                                <td class="acoes">
                                    <a href="produtos.php?editar=<?php echo $produto['id']; ?>" class="btn btn-editar" title="Editar">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="produtos.php?excluir=<?php echo $produto['id']; ?>" class="btn btn-excluir" title="Excluir"
                                       onclick="return confirm('Tem certeza que deseja excluir este produto?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
<tr><td colspan="7">Nenhum produto cadastrado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
