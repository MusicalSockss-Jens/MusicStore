<?php
require __DIR__ . '/inc/bootstrap.php';

// Safety: ensure cart instance exists
if (!$cart) {
    $cart = new Cart($db, $_SESSION['user_id'] ?? null);
}

$action = $_POST['action'] ?? $_GET['action'] ?? null;
$instrumentId = $_POST['instrument_id'] ?? null;
$quantity = $_POST['quantity'] ?? 1;

if ($action === 'add' && $instrumentId) {
    $cart->addItem($instrumentId, (int)$quantity);
    $_SESSION['cart_count'] = $cart->getItemCount();
}

if ($action === 'update') {
    $itemId = $_POST['item_id'] ?? null;
    $newQuantity = $_POST['quantity'] ?? 0;
    if ($itemId) {
        $cart->updateQuantity($itemId, (int)$newQuantity);
        $_SESSION['cart_count'] = $cart->getItemCount();
    }
}

if ($action === 'remove') {
    $itemId = $_GET['id'] ?? null;
    if ($itemId) {
        $cart->removeItem($itemId);
        $_SESSION['cart_count'] = $cart->getItemCount();
    }
}

if ($action === 'checkout') {
    header('Location: checkout.php');
    exit;
}

require __DIR__ . '/inc/header.php';

$items = $cart->getContents();
$total = (float)($cart->getTotal() ?? 0);
?>

<h2>🛒 Winkelwagen</h2>

<?php if (empty($items)): ?>
    <div class="no-items">
        <p>Je winkelwagen is leeg.</p>
        <a href="shop.php" style="color: #667eea; text-decoration: none;">← Verder winkelen</a>
    </div>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden;">
        <thead style="background: #f4f4f4;">
            <tr>
                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #ddd;">Product</th>
                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #ddd;">Prijs</th>
                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #ddd;">Hoeveelheid</th>
                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #ddd;">Subtotaal</th>
                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #ddd;">Acties</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 15px;">
                        <a href="product.php?id=<?php echo $item['instrument_id']; ?>" style="color: #667eea; text-decoration: none;">
                            <?php echo esc($item['name']); ?>
                        </a>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        €<?php echo number_format($item['price'], 2, ',', '.'); ?>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        <form method="POST" style="display: inline-flex; gap: 10px;">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" <?php if(isset($item['stock']) && (int)$item['stock'] > 0): ?>max="<?php echo (int)$item['stock']; ?>"<?php endif; ?> style="width: 60px; padding: 5px; border: 1px solid #ddd; border-radius: 4px;">
                            <button type="submit" style="padding: 5px 10px; background: #667eea; color: white; border: none; border-radius: 4px; cursor: pointer;">Update</button>
                        </form>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        €<?php echo number_format($item['price'] * $item['quantity'], 2, ',', '.'); ?>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        <a href="?action=remove&id=<?php echo $item['id']; ?>" style="color: red; text-decoration: none;">🗑️ Verwijder</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <h3 style="font-size: 1.5em;">Totaal: €<?php echo number_format($total, 2, ',', '.'); ?></h3>
        <form method="POST" style="margin-top: 20px;">
            <input type="hidden" name="action" value="checkout">
            <a href="shop.php" style="padding: 10px 20px; background: #ddd; color: #333; text-decoration: none; border-radius: 4px; display: inline-block;">← Verder winkelen</a>
            <button type="submit" style="padding: 12px 30px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">
                Naar afrekenen →
            </button>
        </form>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
