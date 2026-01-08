<?php
require __DIR__ . '/../inc/bootstrap.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../index.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $productObj->getById($id);
if (!$item) {
    header('Location: products.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'edit') {
    $name = trim($_POST['name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $instrument_type = trim($_POST['instrument_type'] ?? '');
    $skill_level = $_POST['skill_level'] ?? 'beginner';
    $material = trim($_POST['material'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)str_replace(',', '.', $_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $category_id = $_POST['category_id'] ? (int)$_POST['category_id'] : null;
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($name === '' || $brand === '' || $instrument_type === '' || $price <= 0) {
        $error = 'Vul alle verplichte velden in.';
    } else {
        $productObj->update($id, [
            'name' => $name,
            'brand' => $brand,
            'instrument_type' => $instrument_type,
            'skill_level' => $skill_level,
            'material' => $material ?: null,
            'description' => $description ?: null,
            'price' => $price,
            'stock' => $stock,
            'category_id' => $category_id ?: null,
            'is_active' => $is_active
        ]);
        $success = 'Instrument bijgewerkt!';
        $item = $productObj->getById($id);
    }
}

// Add image
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'image') {
    $image_url = trim($_POST['image_url'] ?? '');
    $position = (int)($_POST['position'] ?? 0);
    if ($image_url !== '') {
        $db->insert('images', [
            'instrument_id' => $id,
            'url' => $image_url,
            'position' => $position,
            'alt_text' => $item['name']
        ]);
        $success = 'Afbeelding toegevoegd!';
    } else {
        $error = 'Geef een geldige afbeelding URL.';
    }
}

$categories = $productObj->getCategories();
$images = $productObj->getImages($id);
require __DIR__ . '/../inc/header.php';
?>

<h2>Instrument bewerken</h2>

<?php if ($error): ?>
    <div class="message-error"><?php echo esc($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="message-success"><?php echo esc($success); ?></div>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="form" value="edit">
    <label>Naam*<br><input type="text" name="name" value="<?php echo esc($item['name']); ?>" required></label><br>
    <label>Merk*<br><input type="text" name="brand" value="<?php echo esc($item['brand']); ?>" required></label><br>
    <label>Type*<br><input type="text" name="instrument_type" value="<?php echo esc($item['instrument_type']); ?>" required></label><br>
    <label>Niveau*<br>
        <select name="skill_level" required>
            <?php foreach (['beginner','intermediate','advanced'] as $opt): ?>
                <option value="<?php echo $opt; ?>" <?php echo $item['skill_level']===$opt?'selected':''; ?>><?php echo ucfirst($opt); ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <label>Materiaal<br><input type="text" name="material" value="<?php echo esc($item['material'] ?? ''); ?>"></label><br>
    <label>Beschrijving<br><textarea name="description"><?php echo esc($item['description'] ?? ''); ?></textarea></label><br>
    <label>Prijs*<br><input type="text" name="price" value="<?php echo esc($item['price']); ?>" required></label><br>
    <label>Voorraad<br><input type="number" name="stock" min="0" value="<?php echo (int)$item['stock']; ?>"></label><br>
    <label>Categorie<br>
        <select name="category_id">
            <option value="">-- Geen --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $item['category_id']==$c['id']?'selected':''; ?>><?php echo esc($c['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <label><input type="checkbox" name="is_active" <?php echo $item['is_active']?'checked':''; ?>> Actief</label><br>
    <button type="submit">Opslaan</button>
    <a href="products.php" style="margin-left:10px;">Terug</a>
</form>

<h3>Afbeeldingen</h3>
<?php if (empty($images)): ?>
    <p>Geen afbeeldingen.</p>
<?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:10px;">
        <?php foreach ($images as $img): ?>
            <div style="border:1px solid #ddd;border-radius:6px;padding:8px;text-align:center;">
                <img src="<?php echo esc($img['url']); ?>" alt="" style="max-width:100%;height:100px;object-fit:cover;border-radius:4px;">
                <div style="font-size:12px;color:#666;">Positie: <?php echo (int)$img['position']; ?></div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" style="margin-top:20px;">
    <input type="hidden" name="form" value="image">
    <label>Afbeelding URL<br><input type="url" name="image_url" placeholder="https://..."></label>
    <label>Positie<br><input type="number" name="position" value="0" min="0" style="width:80px;"></label>
    <button type="submit">Toevoegen</button>
</form>

<?php require __DIR__ . '/../inc/footer.php'; ?>
