<?php


$page = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['tipo']);
$userImage = $_SESSION['foto_perfil'] ?? 'img/default-user.png';

// Definir ações por página
switch ($page) {
    case 'index.php':
        $leftLink = null; // na home não mostra voltar
        break;

    case 'dashboard.php':
    case 'painel_geral.php':
        $leftLink = 'javascript:history.back()';
        break;

    case 'login.php':
    case 'register.php':
        $leftLink = 'index.php';
        break;

    default:
        $leftLink = 'javascript:history.back()';
        break;
}

$rightLink = $isLoggedIn ? 'profile.php' : 'login.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
</head>
<body>
<header class="site-header">
    <div class="header-bar">

        <!-- Esquerda: Botão voltar + Logo -->
        <div class="header-left">
            <?php if ($leftLink): ?>
                <a href="<?= $leftLink ?>" class="back-btn">←</a>
            <?php endif; ?>

            <a href="index.php" class="logo">
                <img src="imgs/logo.png" alt="Logo NaPratica" class="logo-img">
            </a>
        </div>

        <!-- Direita: Navegação -->
        <div class="header-right">
            <nav>
                <a href="sobre.php">Sobre</a>
                <a href="contato.php">Contato</a>
                <div class="user-button-separator">
                <a href="<?= $rightLink ?>" class="profile-link">
                    <?php if ($isLoggedIn): ?>
                        <img src="<?= $userImage ?>" class="profile-img" alt="Perfil">
                    <?php else: ?>
                        Login
                    <?php endif; ?>
                    
                </a></div>
            </nav>
        </div>

    </div>
</header>
</body>
</html>
