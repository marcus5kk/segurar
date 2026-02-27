<?php
if(session_status() === PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['usuario_id'])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Segurar Saúde</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="main-header">
        <div class="logo">Segurar Saúde</div>
        <nav class="main-menu">
            <ul>
                <li><a href="index.php" class="menu-btn"><i class="fas fa-chart-line"></i> DASHBOARD</a></li>
                <li><a href="contratos.php" class="menu-btn"><i class="fas fa-file-contract"></i> CONTRATOS</a></li>
                <li><a href="#" class="menu-btn"><i class="fas fa-search"></i> PESQUISA</a></li>
                <li><a href="#" class="menu-btn"><i class="fas fa-calendar-alt"></i> AGENDA</a></li>
                <li><a href="#" class="menu-btn"><i class="fas fa-birthday-cake"></i> ANIVERSARIANTES</a></li>
                <li><a href="#" class="menu-btn"><i class="fas fa-file-alt"></i> RELATORIOS</a></li>
                <li><a href="#" class="menu-btn"><i class="fas fa-dollar-sign"></i> PAGAMENTOS</a></li>
                <li><a href="#" class="menu-btn"><i class="fas fa-user-shield"></i> ADMIN</a></li>
                <li><a href="#" class="menu-btn"><i class="fas fa-user-plus"></i> CADASTROS</a></li>
                <li><a href="logout.php" class="menu-btn logout"><i class="fas fa-sign-out-alt"></i> SAIR</a></li>
            </ul>
        </nav>
    </header>
    <main class="content">