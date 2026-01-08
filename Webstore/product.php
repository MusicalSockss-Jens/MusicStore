<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/header.php';

$instrumentId = $_GET['id'] ?? 0;
if (!$instrumentId) {
    header('Location: shop.php');
    exit;
}

$instrument = $productObj->getById($instrumentId);
if (!$instrument) {
    echo '<div class="no-items">Product niet gevonden.</div>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

$images = $productObj->getImages($instrumentId);
$finishes = $productObj->getFinishes($instrumentId);
?>

<h2><?php echo esc($instrument['name']); ?></h2>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin: 30px 0;">
    <div>
        <?php if (!empty($images)): ?>
            <img src="<?php echo esc($images[0]['url']); ?>" alt="<?php echo esc($instrument['name']); ?>" class="product-image" style="width: 100%;">
            <?php if (count($images) > 1): ?>
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 10px;">
                    <?php foreach ($images as $image): ?>
                        <img src="<?php echo esc($image['url']); ?>" alt="" style="width: 100%; height: 100px; object-fit: cover; border-radius: 4px; cursor: pointer;" onclick="document.querySelector('.product-image').src = this.src">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div>
        <div class="product-details">
            <h3 style="margin-top: 0;">€<?php echo number_format($instrument['price'], 2, ',', '.'); ?></h3>
            
            <p><strong>Merk:</strong> <?php echo esc($instrument['brand']); ?></p>
            <p><strong>Type:</strong> <?php echo esc($instrument['instrument_type']); ?></p>
            <p><strong>Niveau:</strong> <?php echo esc($instrument['skill_level']); ?></p>
            <?php if ($instrument['material']): ?>
                <p><strong>Materiaal:</strong> <?php echo esc($instrument['material']); ?></p>
            <?php endif; ?>
            <p><strong>Voorraad:</strong> <span style="color: <?php echo $instrument['stock'] > 0 ? 'green' : 'red'; ?>;">
                <?php echo $instrument['stock'] > 0 ? $instrument['stock'] . ' beschikbaar' : 'Niet beschikbaar'; ?>
            </span></p>

            <?php if (!empty($finishes)): ?>
                <p><strong>Afwerkingen beschikbaar:</strong></p>
                <ul style="list-style: none; padding: 0;">
                    <?php foreach ($finishes as $finish): ?>
                        <li>• <?php echo esc($finish['name']); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($instrument['stock'] > 0): ?>
                <form method="POST" action="cart.php" style="margin-top: 20px;">
                    <input type="hidden" name="instrument_id" value="<?php echo $instrument['id']; ?>">
                    <label>
                        Hoeveelheid:
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $instrument['stock']; ?>" style="width: 60px; padding: 5px;">
                    </label>
                    <button type="submit" name="action" value="add" style="margin-top: 10px; padding: 12px 24px; background: #667eea; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">
                        ➕ Toevoegen aan winkelwagen
                    </button>
                </form>
            <?php else: ?>
                <p style="color: red; font-weight: bold; margin-top: 20px;">Dit product is momenteel niet beschikbaar.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($instrument['description']): ?>
    <section style="margin: 40px 0; background: white; padding: 20px; border-radius: 8px; border: 1px solid #ddd;">
        <h3>Beschrijving</h3>
        <p><?php echo nl2br(esc($instrument['description'])); ?></p>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
