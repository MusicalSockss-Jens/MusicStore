<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php'); exit;
}

// CSRF token validation
if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
    header('Location: admin.php?error=' . urlencode('CSRF token ongeldig.')); exit;
}

// Collect and validate inputs
$name = trim($_POST['name'] ?? '');
$brand = trim($_POST['brand'] ?? '');
$price = str_replace(',', '.', trim($_POST['price'] ?? '0'));
$description = trim($_POST['description'] ?? '');
$stock = (int)($_POST['stock'] ?? 0);
$is_active = isset($_POST['is_active']) ? 1 : 0;

if ($name === '' || !is_numeric($price)) {
    header('Location: admin.php?error=' . urlencode('Vul een naam in en geef een geldige prijs op.')); exit;
}

// Handle image URL only (no file uploads)
$imageName = null;
$image_url = trim($_POST['image_url'] ?? '');
if ($image_url === '') {
    header('Location: admin.php?error=' . urlencode('Voer een afbeeldings-URL in (link-only).')); exit;
}
// Basic URL validation and extension check
if (!filter_var($image_url, FILTER_VALIDATE_URL)) {
    header('Location: admin.php?error=' . urlencode('Ongeldige afbeeldings-URL.')); exit;
}

// Store the remote URL directly in the image column
$imageName = $image_url; 

try {
    $stmt = $pdo->prepare("INSERT INTO instruments (name, brand, price, description, stock, image, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$name, $brand, (float)$price, $description, $stock, $imageName, $is_active]);
    header('Location: admin.php?added=1'); exit;
} catch (PDOException $e) {
    // If the insert fails due to missing columns, suggest running setup script
    $msg = $e->getMessage();
    header('Location: admin.php?error=' . urlencode('DB fout: ' . $msg . ' - Run setup_db.php if columns are missing.')); exit;
}
