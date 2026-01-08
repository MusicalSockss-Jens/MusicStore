<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
session_start();
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    header('Location: ../login.php?error=' . urlencode('Geen toegang')); exit;
}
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
        header('Location: products_add.php?error=' . urlencode('Naam en geldige prijs verplicht')); exit;
    }
    // generate a URL-friendly slug and ensure uniqueness if the DB requires it
    $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower(trim($name)));
    $slug = trim($slug, '-');
    if ($slug === '') $slug = 'item-' . time();
    $base = $slug;
    $i = 0;
    $checkStmt = $pdo->prepare("SELECT id FROM instruments WHERE slug = ? LIMIT 1");
    while (true) {
        $checkStmt->execute([$slug]);
        if (!$checkStmt->fetch()) break;
        $i++;
        $slug = $base . '-' . $i;
    }

    // Build insert dynamically to match whatever columns exist in this DB
    $cols = ['name','brand','price','description','stock','image','is_active','created_at'];
    $vals = [$name, $brand, (float)$price, $description, $stock, $image, $is_active, date('Y-m-d H:i:s')];

    // Check for optional columns and insert them if present
    $colCheck = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'instruments' AND COLUMN_NAME = ?");
    $dbName = getenv('DB_NAME') ?: 'music_store';

    // slug
    $colCheck->execute([$dbName, 'slug']);
    if ($colCheck->fetch()) {
        array_splice($cols, 1, 0, 'slug');
        array_splice($vals, 1, 0, $slug);
    }
    // instrument_type (set a sensible default)
    $colCheck->execute([$dbName, 'instrument_type']);
    if ($colCheck->fetch()) {
        // place it after brand
        array_splice($cols, 2, 0, 'instrument_type');
        array_splice($vals, 2, 0, 'general');
    }

    // If the instruments table does not have an 'image' column, remove it from the insert
    $colCheck->execute([$dbName, 'image']);
    $hasImageCol = (bool)$colCheck->fetch();
    if (!$hasImageCol) {
        $k = array_search('image', $cols, true);
        if ($k !== false) {
            array_splice($cols, $k, 1);
            array_splice($vals, $k, 1);
        }
    }

    $placeholders = implode(',', array_fill(0, count($cols), '?'));
    $sql = "INSERT INTO instruments (" . implode(',', $cols) . ") VALUES (" . $placeholders . ")";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($vals);

        // If we couldn't store the image on the instruments row, but the caller provided an image URL,
        // fall back to inserting into the images table (if it exists).
        if (!$hasImageCol && $image !== '') {
            $tbl = $pdo->prepare("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'images'");
            $tbl->execute([$dbName]);
            if ($tbl->fetch()) {
                try {
                    $newId = $pdo->lastInsertId();
                    $insImg = $pdo->prepare("INSERT INTO images (instrument_id, url, position, created_at) VALUES (?, ?, 0, ?)");
                    $insImg->execute([$newId, $image, date('Y-m-d H:i:s')]);
                } catch (PDOException $ei) {
                    error_log('Image insert failed: ' . $ei->getMessage());
                }
            }
        }

        header('Location: products.php?added=1'); exit;
    } catch (PDOException $e) {
        error_log('Product add failed: ' . $e->getMessage());
        header('Location: products_add.php?error=' . urlencode('Database error: ' . $e->getMessage())); exit;
    }
}

// show form
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
require __DIR__ . '/../includes/header.php';

if (!empty($_GET['error'])) echo '<p style="color:red">' . esc($_GET['error']) . '</p>';
echo '<h2>Nieuw product toevoegen</h2>';
echo '<form method="post" action="products_add.php">'
    . '<label>Naam: <input type="text" name="name" required></label><br>'
    . '<label>Merk: <input type="text" name="brand"></label><br>'
    . '<label>Prijs: <input type="text" name="price" required></label><br>'
    . '<label>Beschrijving: <textarea name="description"></textarea></label><br>'
    . '<label>Voorraad: <input type="number" name="stock" min="0"></label><br>'
    . '<label>Afbeelding URL: <input type="url" name="image_url" placeholder="https://..."></label><br>'
    . '<label>Actief: <input type="checkbox" name="is_active" checked></label><br>'
    . '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">'
    . '<button type="submit">Voeg toe</button>'
    . '</form>';

require __DIR__ . '/../includes/footer.php';
