<?php
// login_handler.php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php'); exit;
}

$email = trim($_POST['email'] ?? '');
$pw = $_POST['password'] ?? '';
if ($email === '' || $pw === '') {
    header('Location: login.php?error=' . urlencode('Vul email en wachtwoord in')); exit;
}

$stmt = $pdo->prepare("SELECT id, password_hash, Admin FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($pw, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['is_admin'] = (strtoupper($user['Admin'] ?? '') === 'Y');
    $_SESSION['email'] = $email;
    // Redirect admins to admin panel, others to home
    if (!empty($_SESSION['is_admin'])) {
        header('Location: admin.php'); exit;
    } else {
        header('Location: home.php?msg=' . urlencode('Ingelogd')); exit;
    }
} else {
    header('Location: login.php?error=' . urlencode('Ongeldige inloggegevens')); exit;
}
