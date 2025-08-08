<?php
require 'config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

// Verifica se usuário está logado
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Bem-vindo, <?= htmlspecialchars($user['name']) ?></title>
</head>
<body>
    <h1>Olá, <?= htmlspecialchars($user['name']) ?> 👋</h1>
    <img src="<?= htmlspecialchars($user['picture']) ?>" alt="Foto de perfil" width="100"><br>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><a href="logout.php">Sair</a></p>
</body>
</html>
