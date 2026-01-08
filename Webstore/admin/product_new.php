<?php
require __DIR__ . '/../inc/bootstrap.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../index.php');
    exit;
}

// Helper to generate unique slug
function unique_slug($name, $brand, $db) {
    $base = slug($name . '-' . $brand);
    $current = $base;
    $i = 2;
    while ($db->fetchOne('SELECT id FROM instruments WHERE slug = ?', [$current])) {
        $current = $base . '-' . $i;
        $i++;
    }
    return $current;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    $image_url = trim($_POST['image_url'] ?? '');

    if ($name === '' || $brand === '' || $instrument_type === '' || $price <= 0) {
        $error = 'Vul alle verplichte velden in.';
    } else {
        $slugVal = unique_slug($name, $brand, $db);
        $data = compact('name','slugVal','brand','instrument_type','skill_level','material','description','price','stock','category_id','is_active');
        $insertData = [
            'name' => $name,
            'slug' => $slugVal,
            'brand' => $brand,
            'instrument_type' => $instrument_type,
            'skill_level' => $skill_level,
            'material' => $material ?: null,
            'description' => $description ?: null,
            'price' => $price,
            'stock' => $stock,
            'category_id' => $category_id ?: null,
            'is_active' => $is_active
        ];
        $instrumentId = $productObj->create($insertData);

        if ($image_url !== '') {
            $db->insert('images', [
                'instrument_id' => $instrumentId,
                'url' => $image_url,
                'position' => 0,
                'alt_text' => $name
            ]);
        }

        $success = 'Instrument aangemaakt!';
    }
}

$categories = $productObj->getCategories();
require __DIR__ . '/../inc/header.php';
?>

<h2>+ Nieuw Instrument</h2>

<?php if ($error): ?>
    <div class="message-error"><?php echo esc($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="message-success"><?php echo esc($success); ?> <a href="products.php">← Terug naar lijst</a></div>
<?php endif; ?>

<form method="POST">
    <label>Naam*<br><input type="text" name="name" required></label><br>
    <label>Merk*<br><input type="text" name="brand" required></label><br>
    <label>Type*<br><input type="text" name="instrument_type" required></label><br>
    <label>Niveau*<br>
        <select name="skill_level" required>
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advanced">Advanced</option>
        </select>
    </label><br>
    <label>Materiaal<br><input type="text" name="material"></label><br>
    <label>Beschrijving<br><textarea name="description"></textarea></label><br>
    <label>Prijs*<br><input type="text" name="price" required></label><br>
    <label>Voorraad<br><input type="number" name="stock" min="0" value="0"></label><br>
    <label>Categorie<br>
        <select name="category_id">
            <option value="">-- Geen --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo esc($c['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <label>Afbeelding URL<br><input type="url" name="image_url" placeholder="https://..."></label><br>
    <label><input type="checkbox" name="is_active" checked> Actief</label><br>
    <button type="submit">Opslaan</button>
    <a href="products.php" style="margin-left:10px;">Annuleren</a>
</form>

<?php require __DIR__ . '/../inc/footer.php'; ?>
