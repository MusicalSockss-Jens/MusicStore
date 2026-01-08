<?php
require __DIR__ . '/../inc/bootstrap.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../index.php');
    exit;
}

require __DIR__ . '/../inc/header.php';

$orders = $db->fetchAll("SELECT o.*, u.name as customer_name, u.email as customer_email FROM orders o INNER JOIN users u ON o.customer_id = u.id ORDER BY o.date DESC");
?>

<h2>📋 Bestellingen</h2>

<?php if (empty($orders)): ?>
    <div class="no-items"><p>Geen bestellingen.</p></div>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden;">
        <thead style="background: #f4f4f4;">
            <tr>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Order #</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Klant</th>
                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #ddd;">Datum</th>
                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #ddd;">Bedrag</th>
                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #ddd;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px;">
                        <a href="order_view.php?id=<?php echo $order['id']; ?>" style="color:#007bff;text-decoration:none;">
                            #<?php echo $order['id']; ?>
                        </a>
                    </td>
                    <td style="padding: 12px;">
                        <?php echo esc($order['customer_name']); ?><br>
                        <small style="color:#666;"><?php echo esc($order['customer_email']); ?></small>
                    </td>
                    <td style="padding: 12px; text-align: center;"><?php echo date('d-m-Y H:i', strtotime($order['date'])); ?></td>
                    <td style="padding: 12px; text-align: center;">€<?php echo number_format($order['total_amount'], 2, ',', '.'); ?></td>
                    <td style="padding: 12px; text-align: center;">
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

<?php require __DIR__ . '/../inc/footer.php'; ?>
