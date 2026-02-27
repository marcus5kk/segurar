<?php
session_start();
if(isset($_SESSION['usuario_id'])){
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Segurar Saúde</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-bg">
    <div class="login-container">
        <h2>Segurar Saúde</h2>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Usuário</label>
                <input type="text" name="usuario" required>
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" required>
            </div>
            <button type="submit" class="btn">Entrar</button>
            <?php if(isset($_GET['erro'])) echo "<p class='error'>Usuário ou senha incorretos!</p>"; ?>
        </form>
    </div>
    <footer>
        <p>Segurar Saúde &copy; <?php echo date('Y'); ?></p>
    </footer>
</body>
</html>