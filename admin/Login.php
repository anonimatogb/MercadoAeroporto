<?php
session_start();
require_once "../config/admin.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if (
        $_POST['usuario'] == ADMIN_USUARIO &&
        $_POST['senha'] == ADMIN_SENHA
    ) {

        $_SESSION['admin'] = true;

        header("Location: dashboard.php");
        exit;
    }

    $erro = "Usuário ou senha inválidos.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrativo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/admin-login.css">
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">

            <div class="login-brand">
                <i class="fa-solid fa-store"></i>
                <h2>Mercado Aeroporto</h2>
            </div>

            <p class="login-sub">Acesse o painel administrativo</p>

            <?php if (isset($erro)): ?>
                <div class="alert alert-erro"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>

            <form method="POST" class="login-form">

                <div class="login-field">
                    <label for="usuario">Usuário</label>
                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Digite seu usuário"
                        required
                    >
                </div>

                <div class="login-field">
                    <label for="senha">Senha</label>
                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        placeholder="Digite sua senha"
                        required
                    >
                </div>

                <button type="submit" class="login-btn">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Entrar
                </button>

            </form>

            <a href="../view/Index.php" class="login-back">
                <i class="fa-solid fa-arrow-left"></i>
                Voltar para o site
            </a>

        </div>
    </div>

</body>
</html>
