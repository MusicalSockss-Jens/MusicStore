<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/header.php';

$categories = $productObj->getCategories();
$brands = $productObj->getBrands();

$filters = [
    'category_id' => $_GET['category'] ?? null,
    'search' => $_GET['search'] ?? null,
    'brand' => $_GET['brand'] ?? null,
    'skill_level' => $_GET['level'] ?? null,
    'min_price' => $_GET['min_price'] ?? null,
    'max_price' => $_GET['max_price'] ?? null,
    'sort' => $_GET['sort'] ?? 'newest'
];

$instruments = $productObj->getFiltered($filters);

$heading = 'Alle Instrumenten';
if (!empty($filters['search'])) {
    $heading = 'Zoekresultaten voor: ' . esc($filters['search']);
} elseif (!empty($filters['category_id'])) {
    $category = $productObj->getCategoryById($filters['category_id']);
    if ($category) { $heading = esc($category['name']); }
}

echo '<h2>' . $heading . '</h2>';
?>

<div style="display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start;">
    <aside style="background:#fff;padding:16px;border:1px solid #ddd;border-radius:8px;">
        <form method="GET">
            <label style="display:block; margin-bottom:10px;">Zoeken
                <input type="text" name="search" value="<?php echo esc($filters['search'] ?? ''); ?>" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
            </label>

            <label style="display:block; margin-bottom:10px;">Categorie
                <select name="category" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                    <option value="">Alle</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($filters['category_id']==$cat['id'])?'selected':''; ?>><?php echo esc($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label style="display:block; margin-bottom:10px;">Merk
                <select name="brand" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                    <option value="">Alle</option>
                    <?php foreach ($brands as $b): ?>
                        <option value="<?php echo esc($b['brand']); ?>" <?php echo ($filters['brand']==$b['brand'])?'selected':''; ?>><?php echo esc($b['brand']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label style="display:block; margin-bottom:10px;">Niveau
                <select name="level" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                    <option value="">Alle</option>
                    <?php foreach (['beginner'=>'Beginner','intermediate'=>'Intermediate','advanced'=>'Advanced'] as $key=>$label): ?>
                        <option value="<?php echo $key; ?>" <?php echo ($filters['skill_level']===$key)?'selected':''; ?>><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div style="display:flex;gap:10px; margin-bottom:10px;">
                <label style="flex:1;">Min €
                    <input type="number" step="0.01" name="min_price" value="<?php echo esc($filters['min_price'] ?? ''); ?>" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                </label>
                <label style="flex:1;">Max €
                    <input type="number" step="0.01" name="max_price" value="<?php echo esc($filters['max_price'] ?? ''); ?>" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                </label>
            </div>

            <label style="display:block; margin-bottom:10px;">Sorteren
                <select name="sort" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                    <option value="newest" <?php echo ($filters['sort']==='newest')?'selected':''; ?>>Nieuwste</option>
                    <option value="price_asc" <?php echo ($filters['sort']==='price_asc')?'selected':''; ?>>Prijs: laag-hoog</option>
                    <option value="price_desc" <?php echo ($filters['sort']==='price_desc')?'selected':''; ?>>Prijs: hoog-laag</option>
                    <option value="name_asc" <?php echo ($filters['sort']==='name_asc')?'selected':''; ?>>Naam: A-Z</option>
                    <option value="name_desc" <?php echo ($filters['sort']==='name_desc')?'selected':''; ?>>Naam: Z-A</option>
                </select>
            </label>

            <div style="display:flex;gap:10px;">
                <button type="submit" style="flex:1;padding:10px;background:#667eea;color:#fff;border:none;border-radius:4px;cursor:pointer;">Filter</button>
                <a href="shop.php" style="flex:1;padding:10px;background:#ddd;color:#333;text-decoration:none;border-radius:4px;text-align:center;">Reset</a>
            </div>
        </form>
    </aside>

    <div>

<?php if (empty($instruments)): ?>
    <div class="no-items">
        <p>Geen instrumenten gevonden.</p>
    </div>
<?php else: ?>
    <ul class="instruments-list">
        <?php foreach ($instruments as $instrument): ?>
            <li>
                <?php
                $images = $productObj->getImages($instrument['id']);
                if (!empty($images)):
                ?>
                    <a href="product.php?id=<?php echo $instrument['id']; ?>">
                        <img src="<?php echo esc($images[0]['url']); ?>" alt="<?php echo esc($instrument['name']); ?>" class="thumb">
                    </a>
                <?php endif; ?>
                <div style="flex: 1;">
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <a href="product.php?id=<?php echo $instrument['id']; ?>"><strong><?php echo esc($instrument['name']); ?></strong></a>
                        <?php if ((int)$instrument['stock'] === 0): ?>
                            <span style="background:#f8d7da;color:#721c24;padding:3px 8px;border-radius:4px;font-size:12px;font-weight:600;">Uitverkocht</span>
                        <?php endif; ?>
                    </div>
                    <p style="margin: 5px 0; color: #666;">
                        <strong>Merk:</strong> <?php echo esc($instrument['brand']); ?><br>
                        <strong>Type:</strong> <?php echo esc($instrument['instrument_type']); ?><br>
                        <strong>Niveau:</strong> <?php echo esc($instrument['skill_level']); ?>
                    </p>
                    <p style="margin: 5px 0; color: #333;"><strong>€<?php echo number_format($instrument['price'], 2, ',', '.'); ?></strong></p>
                    <p style="margin: 5px 0; color: #999; font-size: 0.9em;">
                        Voorraad: <?php echo $instrument['stock']; ?>
                    </p>
                </div>
                <div>
                    <a href="product.php?id=<?php echo $instrument['id']; ?>" style="padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 4px; display: inline-block;">
                        Bekijken
                    </a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

    </div>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
