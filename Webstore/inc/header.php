<?php
// Header file - don't start session here, it's in bootstrap
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Store - Instrumenten</title>
    <!-- Main Stylesheets -->
    <link rel="stylesheet" href="<?php echo substr($_SERVER['SCRIPT_NAME'], 0, strrpos($_SERVER['SCRIPT_NAME'], '/') + 1); ?>css/main.css">
    <link rel="stylesheet" href="<?php echo substr($_SERVER['SCRIPT_NAME'], 0, strrpos($_SERVER['SCRIPT_NAME'], '/') + 1); ?>css/instruments.css">
    <link rel="stylesheet" href="<?php echo substr($_SERVER['SCRIPT_NAME'], 0, strrpos($_SERVER['SCRIPT_NAME'], '/') + 1); ?>css/forms.css">
    <link rel="stylesheet" href="<?php echo substr($_SERVER['SCRIPT_NAME'], 0, strrpos($_SERVER['SCRIPT_NAME'], '/') + 1); ?>css/messages.css">
    <link rel="stylesheet" href="<?php echo substr($_SERVER['SCRIPT_NAME'], 0, strrpos($_SERVER['SCRIPT_NAME'], '/') + 1); ?>css/responsive.css">
</head>
<body>
<header>
    <h1>🎵 Music Store</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="cart.php">🛒 Winkelwagen <?php if (isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0) echo '(' . $_SESSION['cart_count'] . ')'; ?></a>
        <?php if (isLoggedIn()): ?>
            <a href="account.php">Mijn Account</a>
            <a href="logout.php">Uitloggen</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="signup.php">Registreren</a>
        <?php endif; ?>
        <?php if (isAdmin()): ?>
            <a href="admin/" style="background-color: #ff6b6b;">Admin</a>
        <?php endif; ?>
    </nav>
</header>
<main>
