<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
session_start();
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    header('Location: ../login.php?error=' . urlencode('Geen toegang')); exit;
}
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
require __DIR__ . '/../includes/header.php';

$users = $pdo->query("SELECT id, username, name, email, Admin, created_at FROM users ORDER BY created_at DESC")->fetchAll();
?>

<h2>👥 Gebruikers</h2>

<?php if (empty($users)): ?>
    <div class="no-items"><p>Geen gebruikers.</p></div>
<?php else: ?>
    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden;">
        <thead style="background: #f4f4f4;">
            <tr>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">ID</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Naam</th>
                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #ddd;">Email</th>
                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #ddd;">Rol</th>
                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #ddd;">Aangemaakt</th>
                <th style="padding: 12px; text-align: center; border-bottom: 2px solid #ddd;">Acties</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 12px;"><?php echo (int)$u['id']; ?></td>
                    <td style="padding: 12px;"><?php echo esc($u['name'] ?? $u['username'] ?? ''); ?></td>
                    <td style="padding: 12px;"><?php echo esc($u['email']); ?></td>
                    <td style="padding: 12px; text-align: center;">
                        <span style="padding: 4px 8px; border-radius: 4px; <?php echo ($u['Admin']==='Y')?'background:#28a745;color:#fff;':'background:#6c757d;color:#fff;'; ?>">
                            <?php echo ($u['Admin']==='Y')?'Admin':'Klant'; ?>
                        </span>
                    </td>
                    <td style="padding: 12px; text-align: center;"><?php echo esc($u['created_at']); ?></td>
                    <td style="padding: 12px; text-align: center;">
                        <form method="post" action="user_toggle.php" style="display:inline">
                            <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                            <button type="submit" style="background:none;border:1px solid #ccc;padding:4px 8px;cursor:pointer"><?php echo (strtoupper($u['Admin'] ?? '') === 'Y') ? 'Maak geen admin' : 'Maak admin'; ?></button>
                        </form>
                        <?php if ((int)$u['id'] !== (int)($_SESSION['user_id'] ?? 0)): ?>
                        <form method="post" action="user_delete.php" style="display:inline;margin-left:8px" onsubmit="return confirm('Weet je zeker dat je deze gebruiker wilt verwijderen?')">
                            <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                            <button type="submit" style="background:none;border:none;color:#d00;cursor:pointer">Verwijder</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
