<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
session_start();
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    header('Location: ../login.php?error=' . urlencode('Geen toegang')); exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: users.php'); exit; }
if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
    header('Location: users.php?error=' . urlencode('Invalid CSRF')); exit;
}
$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { header('Location: users.php'); exit; }
// get current value
$stmt = $pdo->prepare("SELECT Admin FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$curr = $stmt->fetchColumn();
$new = (strtoupper($curr ?? '') === 'Y') ? 'N' : 'Y';
// prevent removing admin from last admin? check count
if ($new === 'N') {
    $count = $pdo->query("SELECT COUNT(*) FROM users WHERE Admin = 'Y'")->fetchColumn();
    if ($count <= 1 && strtoupper($curr ?? '') === 'Y') {
        header('Location: users.php?error=' . urlencode('Kan de laatste admin niet verwijderen')); exit;
    }
}
$stmt = $pdo->prepare("UPDATE users SET Admin = ? WHERE id = ?");
$stmt->execute([$new, $id]);
header('Location: users.php?msg=' . urlencode('Rol bijgewerkt')); exit;