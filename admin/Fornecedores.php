<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

require_once '../db/Database.php';
require_once '../controller/FornecedoresController.php';

$fornecedoresController = new FornecedoresController($pdo);

$mensagem = '';
$erro = '';

// ---- Ações de CRUD ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $acao = $_POST['acao'] ?? '';

    if ($acao === 'cadastrar') {
        $nome     = trim($_POST['nome'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');
        $cnpj     = trim($_POST['cnpj'] ?? '');
        $email    = trim($_POST['email'] ?? '');

        if ($nome !== '' && $telefone !== '' && $cnpj !== '') {
            $fornecedoresController->cadastrar($nome, $telefone, $cnpj, $email);
            $mensagem = 'Fornecedor cadastrado com sucesso!';
        } else {
            $erro = 'Preencha os campos obrigatórios (nome, telefone e CNPJ).';
        }
    }

    if ($acao === 'editar') {
        $id       = (int) ($_POST['id'] ?? 0);
        $nome     = trim($_POST['nome'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');
        $cnpj     = trim($_POST['cnpj'] ?? '');
        $email    = trim($_POST['email'] ?? '');

        if ($id > 0 && $nome !== '' && $telefone !== '' && $cnpj !== '') {
            $fornecedoresController->editar($id, $nome, $telefone, $cnpj, $email);
            $mensagem = 'Fornecedor atualizado com sucesso!';
        } else {
            $erro = 'Dados inválidos para edição.';
        }
    }
}

// Ação de excluir via GET
if (isset($_GET['excluir']) && is_numeric($_GET['excluir'])) {
    $fornecedoresController->excluir((int) $_GET['excluir']);
    $mensagem = 'Fornecedor excluído com sucesso!';
}

// Fornecedor em edição
$fornecedorEdicao = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $fornecedorEdicao = $fornecedoresController->buscarPorId((int) $_GET['editar']);
}

// Listagem (com busca por palavra-chave)
$termoBusca = trim($_GET['busca'] ?? '');
if ($termoBusca !== '') {
    $fornecedores = $fornecedoresController->buscarPorTermo($termoBusca);
} else {
    $fornecedores = $fornecedoresController->listarFornecedores();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fornecedores - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/admin-fornecedores.css">
</head>
<body>
<div class="container">

    <aside>
        <h2>Mercado Aeroporto</h2>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="produtos.php"><i class="fa-solid fa-box"></i> Produtos</a>
        <a href="fornecedores.php" class="ativo"><i class="fa-solid fa-truck-field"></i> Fornecedores</a>
        <a href="pedidos.php"><i class="fa-solid fa-cart-shopping"></i> Pedidos</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
    </aside>

    <main>
        <h1>Fornecedores</h1>

        <?php if ($mensagem): ?>
            <div class="alert alert-sucesso"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="alert alert-erro"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <!-- Formulário de cadastro / edição -->
        <div class="card-form">
            <h2><?php echo $fornecedorEdicao ? 'Editar Fornecedor' : 'Cadastrar Fornecedor'; ?></h2>

            <form method="POST">
                <?php if ($fornecedorEdicao): ?>
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id" value="<?php echo $fornecedorEdicao['id']; ?>">
                <?php else: ?>
                    <input type="hidden" name="acao" value="cadastrar">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nome *</label>
                        <input type="text" name="nome" value="<?php echo $fornecedorEdicao ? htmlspecialchars($fornecedorEdicao['nome']) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Telefone *</label>
                        <input type="text" name="telefone" value="<?php echo $fornecedorEdicao ? htmlspecialchars($fornecedorEdicao['telefone']) : ''; ?>" placeholder="(00) 00000-0000" required>
                    </div>

                    <div class="form-group">
                        <label>CNPJ *</label>
                        <input type="text" name="cnpj" value="<?php echo $fornecedorEdicao ? htmlspecialchars($fornecedorEdicao['cnpj']) : ''; ?>" placeholder="00.000.000/0000-00" required>
                    </div>

                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" value="<?php echo $fornecedorEdicao ? htmlspecialchars($fornecedorEdicao['email']) : ''; ?>" placeholder="contato@empresa.com">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-salvar">
                        <i class="fa-solid fa-save"></i>
                        <?php echo $fornecedorEdicao ? 'Atualizar' : 'Cadastrar'; ?>
                    </button>

                    <?php if ($fornecedorEdicao): ?>
                        <a href="fornecedores.php" class="btn btn-cancelar">
                            <i class="fa-solid fa-xmark"></i> Cancelar
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Busca por palavra-chave -->
        <div class="busca-wrapper">
            <form method="GET" action="fornecedores.php">
                <input type="text" name="busca" value="<?php echo htmlspecialchars($termoBusca); ?>" placeholder="Pesquisar por nome, telefone, CNPJ ou e-mail...">
                <button type="submit" class="btn btn-buscar">
                    <i class="fa-solid fa-magnifying-glass"></i> Buscar
                </button>
                <?php if ($termoBusca !== ''): ?>
                    <a href="fornecedores.php" class="btn btn-cancelar">
                        <i class="fa-solid fa-xmark"></i> Limpar
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Lista de fornecedores -->
        <div class="tabela-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>CNPJ</th>
                        <th>E-mail</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($fornecedores) > 0): ?>
                        <?php foreach ($fornecedores as $fornecedor): ?>
                            <tr>
                                <td><?php echo $fornecedor['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($fornecedor['nome']); ?></strong></td>
                                <td><?php echo htmlspecialchars($fornecedor['telefone']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['cnpj']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['email']); ?></td>
                                <td class="acoes">
                                    <a href="fornecedores.php?editar=<?php echo $fornecedor['id']; ?>" class="btn btn-editar" title="Editar">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="fornecedores.php?excluir=<?php echo $fornecedor['id']; ?>" class="btn btn-excluir" title="Excluir"
                                       onclick="return confirm('Tem certeza que deseja excluir este fornecedor?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6">Nenhum fornecedor encontrado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
