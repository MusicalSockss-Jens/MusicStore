<?php
// includes/header.php
// Session may be started elsewhere; ensure it's available
if (session_status() === PHP_SESSION_NONE) session_start();
$isAdmin = !empty($_SESSION['is_admin']) && (($_SESSION['is_admin'] === true) || (strtoupper($_SESSION['is_admin'] ?? '') === 'Y'));
$isLoggedIn = !empty($_SESSION['user_id']);
$displayName = $_SESSION['user_name'] ?? $_SESSION['email'] ?? null;
// Detect admin area by URI
$isAdminArea = (strpos($_SERVER['REQUEST_URI'] ?? '', '/admin') !== false);
// Compute a stable project base path so links in /admin/ still point to the app root
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
if (strpos($scriptDir, '/admin') !== false) {
    $base = rtrim(substr($scriptDir, 0, strpos($scriptDir, '/admin')), '/');
} else {
    $base = rtrim($scriptDir, '/');
}
// When base is empty, use '/' as placeholder but normalize for links below
if ($base === '') $base = '/';
$basePrefix = ($base === '/') ? '' : $base;
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Store</title>
    <!-- Main Stylesheets -->
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/instruments.css">
    <link rel="stylesheet" href="css/forms.css">
    <link rel="stylesheet" href="css/messages.css">
    <link rel="stylesheet" href="css/responsive.css">
    <?php if ($isAdminArea): ?>
    <style>
        /* Admin-specific quick styles */
        .admin-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin:20px 0}
        .admin-card{display:block;background:#fff;padding:20px;border-radius:8px;border:1px solid #e6e6e6;transition:transform .15s,box-shadow .15s;color:inherit;text-decoration:none}
        .admin-card:hover{transform:translateY(-6px);box-shadow:0 10px 30px rgba(0,0,0,0.08)}
        .btn{display:inline-block;padding:8px 12px;border-radius:6px;border:1px solid #007bff;background:#007bff;color:#fff;text-decoration:none}
        table.admin-table{width:100%;border-collapse:collapse;background:#fff;border-radius:6px;overflow:hidden}
        table.admin-table th, table.admin-table td{padding:10px;border-bottom:1px solid #eee;text-align:left}
        .muted{color:#6c757d}
    </style>
    <?php endif; ?>
</head>
<body>
<header>
    <h1>Music Store</h1>
    <nav>
        <a href="<?php echo $basePrefix; ?>/home.php">Home</a>
        <a href="<?php echo $basePrefix; ?>/instruments.php">Instrumenten</a>
        <?php if ($isAdmin): ?>
            <a href="<?php echo $basePrefix; ?>/admin/index.php">Admin</a>
        <?php endif; ?>

        <?php if ($isLoggedIn): ?>
            <?php if ($displayName): ?>
                <span style="color:#fff;margin-right:10px">Ingelogd als: <?php echo htmlspecialchars($displayName); ?></span>
            <?php endif; ?>
            <a href="<?php echo $basePrefix; ?>/logout.php">Uitloggen</a>
        <?php else: ?>
            <a href="<?php echo $basePrefix; ?>/login.php">Login</a>
            <a href="<?php echo $basePrefix; ?>/make_account.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main>
