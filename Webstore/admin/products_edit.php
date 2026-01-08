<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
session_start();
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    header('Location: ../login.php?error=' . urlencode('Geen toegang')); exit;
}
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: products.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        header('Location: products.php?error=' . urlencode('Invalid CSRF')); exit;
    }
    $name = trim($_POST['name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $price = str_replace(',', '.', trim($_POST['price'] ?? '0'));
    $description = trim($_POST['description'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $image = trim($_POST['image_url'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    if ($name === '' || !is_numeric($price)) {
        header('Location: products_edit.php?id=' . $id . '&error=' . urlencode('Naam en geldige prijs verplicht')); exit;
    }

    // Build UPDATE dynamically to avoid referencing columns that don't exist (e.g., image)
    $colCheck = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'instruments' AND COLUMN_NAME = ?");
    $dbName = getenv('DB_NAME') ?: 'music_store';

    $cols = ['name','brand','price','description','stock','image','is_active'];
    $vals = [$name, $brand, (float)$price, $description, $stock, $image, $is_active];

    // Remove image column if it doesn't exist
    $colCheck->execute([$dbName, 'image']);
    $hasImageCol = (bool)$colCheck->fetch();
    if (!$hasImageCol) {
        $k = array_search('image', $cols, true);
        if ($k !== false) { array_splice($cols, $k, 1); array_splice($vals, $k, 1); }
    }

    $set = implode('=?, ', $cols) . '=?';
    $sql = "UPDATE instruments SET $set WHERE id = ?";
    $vals[] = $id;

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($vals);

        // If there's no image column but an image URL was provided, upsert into images table if available
        if (!$hasImageCol && $image !== '') {
            $tbl = $pdo->prepare("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'images'");
            $tbl->execute([$dbName]);
            if ($tbl->fetch()) {
                $sel = $pdo->prepare("SELECT id FROM images WHERE instrument_id = ? LIMIT 1");
                $sel->execute([$id]);
                $imgRow = $sel->fetch();
                if ($imgRow) {
                    $upd = $pdo->prepare("UPDATE images SET url = ? WHERE id = ?");
                    $upd->execute([$image, $imgRow['id']]);
                } else {
                    $ins = $pdo->prepare("INSERT INTO images (instrument_id, url, position, created_at) VALUES (?, ?, 0, ?)");
                    $ins->execute([$id, $image, date('Y-m-d H:i:s')]);
                }
            }
        }

        header('Location: products.php?updated=1'); exit;
    } catch (PDOException $e) {
        error_log('Product update failed: ' . $e->getMessage());
        header('Location: products_edit.php?id=' . $id . '&error=' . urlencode('Database error: ' . $e->getMessage())); exit;
    }
}

// show form
$stmt = $pdo->prepare("SELECT * FROM instruments WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$it = $stmt->fetch();
if (!$it) { header('Location: products.php'); exit; }

// Determine image value for the form: prefer instruments.image if present, otherwise try images table
$image = $it['image'] ?? '';
if ($image === '') {
    $dbName = getenv('DB_NAME') ?: 'music_store';
    $tbl = $pdo->prepare("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'images'");
    $tbl->execute([$dbName]);
    if ($tbl->fetch()) {
        $sel = $pdo->prepare("SELECT url FROM images WHERE instrument_id = ? ORDER BY position ASC LIMIT 1");
        $sel->execute([$id]);
        $img = $sel->fetch();
        if ($img) $image = $img['url'];
    }
}

if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
require __DIR__ . '/../includes/header.php';

if (!empty($_GET['error'])) echo '<p style="color:red">' . esc($_GET['error']) . '</p>';
echo '<h2>Bewerk product</h2>';
echo '<form method="post" action="products_edit.php?id=' . $id . '">'
    . '<label>Naam: <input type="text" name="name" required value="' . esc($it['name']) . '"></label><br>'
    . '<label>Merk: <input type="text" name="brand" value="' . esc($it['brand']) . '"></label><br>'
    . '<label>Prijs: <input type="text" name="price" required value="' . esc($it['price']) . '"></label><br>'
    . '<label>Beschrijving: <textarea name="description">' . esc($it['description'] ?? '') . '</textarea></label><br>'
    . '<label>Voorraad: <input type="number" name="stock" min="0" value="' . (int)$it['stock'] . '"></label><br>'
    . '<label>Afbeelding URL: <input type="url" name="image_url" value="' . esc($it['image'] ?? '') . '"></label><br>'
    . '<label>Actief: <input type="checkbox" name="is_active" ' . ($it['is_active'] ? 'checked' : '') . '></label><br>'
    . '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">'
    . '<button type="submit">Bewaar</button>'
    . '</form>';

require __DIR__ . '/../includes/footer.php';
