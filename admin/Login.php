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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrativo</title>
</head>
<body>
    <form method="POST">

    <h2>Área Administrativa</h2>

    <input
        type="text"
        name="usuario"
        placeholder="Usuário"
        required
    >

    <input
        type="password"
        name="senha"
        placeholder="Senha"
        required
    >

    <button type="submit">
        Entrar
    </button>

</form>
</body>
</html>