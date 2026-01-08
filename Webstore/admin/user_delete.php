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
// prevent deleting self
if ($id === (int)($_SESSION['user_id'] ?? 0)) {
    header('Location: users.php?error=' . urlencode('Je kunt jezelf niet verwijderen')); exit;
}
// prevent deleting last admin
$stmt = $pdo->prepare("SELECT Admin FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$curr = $stmt->fetchColumn();
if (strtoupper($curr ?? '') === 'Y') {
    $count = $pdo->query("SELECT COUNT(*) FROM users WHERE Admin = 'Y'")->fetchColumn();
    if ($count <= 1) {
        header('Location: users.php?error=' . urlencode('Kan de laatste admin niet verwijderen')); exit;
    }
}
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);
header('Location: users.php?msg=' . urlencode('Gebruiker verwijderd')); exit;