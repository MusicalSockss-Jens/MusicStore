<?php
require __DIR__ . '/../inc/bootstrap.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../index.php');
    exit;
}

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = $userObj->getOrderById($orderId);
if (!$order) {
    header('Location: orders.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = $_POST['status'] ?? '';
    if ($userObj->updateOrderStatus($orderId, $newStatus)) {
        $order = $userObj->getOrderById($orderId); // refresh data
        $statusMessage = 'Status bijgewerkt naar ' . htmlspecialchars($newStatus);
    } else {
        $errorMessage = 'Ongeldige status.';
    }
}

$items = $userObj->getOrderDetails($orderId);
require __DIR__ . '/../inc/header.php';
?>

<h2>Order #<?php echo $order['id']; ?></h2>

<?php if (!empty($statusMessage)): ?>
    <div class="message-success"><?php echo $statusMessage; ?></div>
<?php endif; ?>
<?php if (!empty($errorMessage)): ?>
    <div class="message-error"><?php echo $errorMessage; ?></div>
<?php endif; ?>

<section style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;">
    <div style="background:#fff;padding:20px;border:1px solid #ddd;border-radius:8px;">
        <h3>Details</h3>
        <p><strong>Klant:</strong> <?php echo esc($order['customer_name']); ?> (<?php echo esc($order['customer_email']); ?>)</p>
        <p><strong>Datum:</strong> <?php echo date('d-m-Y H:i', strtotime($order['date'])); ?></p>
        <p><strong>Bedrag:</strong> €<?php echo number_format($order['total_amount'], 2, ',', '.'); ?></p>
        <p><strong>Verzendadres:</strong><br><?php echo nl2br(esc($order['shipping_address'])); ?></p>
        <p><strong>Betaalmethode:</strong> <?php echo esc($order['payment_method']); ?></p>
        <p><strong>Status:</strong>
            <span style="padding:5px 10px;border-radius:4px;
                <?php 
                echo match($order['status']) {
                    'pending' => 'background:#ffc107;color:#000;',
                    'processing' => 'background:#17a2b8;color:#fff;',
                    'shipped' => 'background:#007bff;color:#fff;',
                    'delivered' => 'background:#28a745;color:#fff;',
                    'cancelled' => 'background:#dc3545;color:#fff;',
                    default => ''
                };
                ?>">
                <?php echo ucfirst($order['status']); ?>
            </span>
        </p>
    </div>

    <div style="background:#fff;padding:20px;border:1px solid #ddd;border-radius:8px;">
        <h3>Status bijwerken</h3>
        <form method="POST">
            <label>Status
                <select name="status" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:4px;">
                    <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $st): ?>
                        <option value="<?php echo $st; ?>" <?php echo $order['status']===$st?'selected':''; ?>><?php echo ucfirst($st); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" style="margin-top:12px;padding:10px 16px;background:#007bff;color:#fff;border:none;border-radius:4px;cursor:pointer;">Opslaan</button>
            <a href="orders.php" style="margin-left:10px;">Terug</a>
        </form>
    </div>
</section>

<h3>Orderregels</h3>
<?php if (empty($items)): ?>
    <div class="no-items"><p>Geen orderregels.</p></div>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden;">
        <thead style="background: #f4f4f4;">
            <tr>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Product</th>
                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #ddd;">Aantal</th>
                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #ddd;">Prijs</th>
                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #ddd;">Subtotaal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $it): ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px;">
                        <?php echo esc($it['name']); ?>
                    </td>
                    <td style="padding: 12px; text-align: center;"><?php echo (int)$it['quantity']; ?></td>
                    <td style="padding: 12px; text-align: center;">€<?php echo number_format($it['price'],2,',','.'); ?></td>
                    <td style="padding: 12px; text-align: center;">€<?php echo number_format($it['price']*$it['quantity'],2,',','.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../inc/footer.php'; ?>
