<?php
require __DIR__ . '/inc/bootstrap.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = getCurrentUser();
require __DIR__ . '/inc/header.php';
?>

<h2>Mijn Account</h2>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin: 30px 0;">
    <div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #ddd;">
        <h3 style="margin-top: 0;">Persoonlijke informatie</h3>
        <p><strong>Naam:</strong> <?php echo esc($user['name']); ?></p>
        <p><strong>E-mailadres:</strong> <?php echo esc($user['email']); ?></p>
        <?php if ($user['phone']): ?>
            <p><strong>Telefoon:</strong> <?php echo esc($user['phone']); ?></p>
        <?php endif; ?>
        <?php if ($user['address']): ?>
            <p><strong>Adres:</strong> <?php echo esc($user['address']); ?></p>
        <?php endif; ?>
        <p><small>Lid sinds: <?php echo date('d-m-Y', strtotime($user['created_at'])); ?></small></p>
    </div>

    <div style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #ddd;">
        <h3 style="margin-top: 0;">Quick Links</h3>
        <ul style="list-style: none; padding: 0;">
            <li style="margin-bottom: 10px;"><a href="shop.php" style="color: #667eea; text-decoration: none;">🛍️ Verder winkelen</a></li>
            <li style="margin-bottom: 10px;"><a href="cart.php" style="color: #667eea; text-decoration: none;">🛒 Mijn winkelwagen</a></li>
            <li style="margin-bottom: 10px;"><a href="logout.php" style="color: red; text-decoration: none;">🚪 Uitloggen</a></li>
        </ul>
    </div>
</div>

<h3>Mijn Bestellingen</h3>

<?php
$orders = $userObj->getOrders($_SESSION['user_id']);
if (empty($orders)):
?>
    <div class="no-items">
        <p>Je hebt nog geen bestellingen geplaatst.</p>
    </div>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; margin-top: 20px;">
        <thead style="background: #f4f4f4;">
            <tr>
                <th style="padding: 15px; text-align: left; border-bottom: 2px solid #ddd;">Bestelling ID</th>
                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #ddd;">Datum</th>
                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #ddd;">Bedrag</th>
                <th style="padding: 15px; text-align: center; border-bottom: 2px solid #ddd;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 15px;"><strong>#<?php echo $order['id']; ?></strong></td>
                    <td style="padding: 15px; text-align: center;">
                        <?php echo date('d-m-Y H:i', strtotime($order['date'])); ?>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        €<?php echo number_format($order['total_amount'], 2, ',', '.'); ?>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        <span style="padding: 5px 10px; border-radius: 4px; 
                            <?php 
                            echo match($order['status']) {
                                'pending' => 'background: #ffc107; color: #000;',
                                'processing' => 'background: #17a2b8; color: #fff;',
                                'shipped' => 'background: #007bff; color: #fff;',
                                'delivered' => 'background: #28a745; color: #fff;',
                                'cancelled' => 'background: #dc3545; color: #fff;',
                                default => ''
                            };
                            ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php if (isset($_GET['success'])): ?>
    <div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px 15px; border-radius: 4px; margin: 20px 0;">
        ✓ Bestelling succesvol geplaatst! Bedankt voor uw aankoop.
    </div>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
