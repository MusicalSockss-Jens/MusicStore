<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
session_start();
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    header('Location: ../login.php?error=' . urlencode('Geen toegang')); exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: products.php'); exit; }
if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
    header('Location: products.php?error=' . urlencode('Invalid CSRF')); exit;
}
$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { header('Location: products.php'); exit; }

try {
    $stmt = $pdo->prepare("DELETE FROM instruments WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->rowCount() > 0) {
        header('Location: products.php?deleted=1'); exit;
    }
    // nothing deleted (maybe id not found)
    header('Location: products.php?error=' . urlencode('Product niet gevonden')); exit;
} catch (PDOException $e) {
    // Foreign key constraint or related records may block deletion
    // MySQL uses SQLSTATE 23000 for integrity constraint, with error code 1451
    if ($e->getCode() === '23000' || strpos($e->getMessage(), '1451') !== false) {
        // attempt soft-delete if available
        $colCheck = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'instruments' AND COLUMN_NAME = ?");
        $dbName = getenv('DB_NAME') ?: 'music_store';
        $colCheck->execute([$dbName, 'is_active']);
        if ($colCheck->fetch()) {
            try {
                $upd = $pdo->prepare("UPDATE instruments SET is_active = 0 WHERE id = ?");
                $upd->execute([$id]);
                header('Location: products.php?deleted=1&soft=1'); exit;
            } catch (PDOException $u) {
                error_log('Product soft-delete failed: ' . $u->getMessage());
                header('Location: products.php?error=' . urlencode('Kon product niet verwijderen of deactiveren')); exit;
            }
        }
        error_log('Product delete blocked by foreign key: ' . $e->getMessage());
        header('Location: products.php?error=' . urlencode('Kan niet verwijderen vanwege gerelateerde records. Verwijder die eerst of deactiveer het product.')); exit;
    }

    error_log('Product delete failed: ' . $e->getMessage());
    header('Location: products.php?error=' . urlencode('Database error: ' . $e->getMessage())); exit;
}
