<?php
require_once __DIR__ . '/auth.php';
exigirLogin();
$usuario = usuarioAtual();
$paginaAtual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mente Aberta - Gerenciador Financeiro</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="app-header">
        <div class="logo"> 𖡎 Mente Aberta </div>
        <div class="user-info">
            <span><?= htmlspecialchars($usuario['nome']) ?></span>
            <a href="logout.php">Sair</a>
        </div>
    </header>
    <div class="container">
