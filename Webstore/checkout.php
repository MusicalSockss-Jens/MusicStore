<?php
require __DIR__ . '/inc/bootstrap.php';

// Safety: ensure cart instance exists for logged-in users
if (!$cart && isset($_SESSION['user_id'])) {
    $cart = new Cart($db, $_SESSION['user_id']);
}

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$error = '';
$items = $cart->getContents();
$total = $cart->getTotal();

if (empty($items)) {
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingAddress = $_POST['shipping_address'] ?? '';
    $paymentMethod = $_POST['payment_method'] ?? '';

    if (empty($shippingAddress) || empty($paymentMethod)) {
        $error = 'Alle velden zijn verplicht.';
    } else {
        // Create order
        $orderId = $userObj->createOrder(
            $_SESSION['user_id'],
            $items,
            $total,
            $shippingAddress,
            $paymentMethod
        );

        if ($orderId === false) {
            $error = 'Niet genoeg voorraad voor een of meer items. Pas je winkelwagen aan en probeer opnieuw.';
            // Refresh cart data in case quantities were clamped elsewhere
            $items = $cart->getContents();
            $total = $cart->getTotal();
        } else {
            // Clear cart
            $cart->clear();
            $_SESSION['cart_count'] = 0;

            // Redirect to success page
            header('Location: account.php?order_id=' . $orderId . '&success=1');
            exit;
        }
    }
}

require __DIR__ . '/inc/header.php';
?>

<h2>Afrekenen</h2>

<?php if ($error): ?>
    <div style="background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 12px 15px; border-radius: 4px; margin: 15px 0;">
        <?php echo esc($error); ?>
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin: 30px 0;">
    <div>
        <h3>Verzendgegevens</h3>
        <form method="POST" style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #ddd;">
            <label>
                Verzendadres:
                <textarea name="shipping_address" required style="width: 100%; padding: 10px 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px; min-height: 100px;"></textarea>
            </label>

            <label style="display: block; margin-top: 15px;">
                Betaalmethode:
                <select name="payment_method" required style="width: 100%; padding: 10px 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">-- Selecteer --</option>
                    <option value="creditcard">Creditcard</option>
                    <option value="bankreturn">Bankovermaking</option>
                    <option value="paypal">PayPal</option>
                    <option value="ideal">iDEAL</option>
                </select>
            </label>

            <button type="submit" style="margin-top: 20px; padding: 12px 24px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">
                ✓ Bestelling plaatsen
            </button>
        </form>
    </div>

    <div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #ddd; height: fit-content;">
        <h3 style="margin-top: 0;">Bestellingsoverzicht</h3>
        <?php foreach ($items as $item): ?>
            <div style="margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #ddd;">
                <p style="margin: 0; font-weight: bold;">
                    <?php echo esc($item['name']); ?>
                    <span style="color: #666;">x<?php echo $item['quantity']; ?></span>
                </p>
                <p style="margin: 5px 0 0 0; color: #667eea;">
                    €<?php echo number_format($item['price'] * $item['quantity'], 2, ',', '.'); ?>
                </p>
            </div>
        <?php endforeach; ?>
        <div style="margin-top: 15px; padding-top: 15px; border-top: 2px solid #ddd;">
            <p style="margin: 0; font-size: 1.2em;">
                <strong>Totaal: €<?php echo number_format($total, 2, ',', '.'); ?></strong>
            </p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
