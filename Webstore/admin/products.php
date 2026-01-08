<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
session_start();
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    header('Location: ../login.php?error=' . urlencode('Geen toegang')); exit;
}
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
require __DIR__ . '/../includes/header.php';

echo "<h2>Admin - Producten beheren</h2>";

if (!empty($_GET['added'])) echo "<p style=\"color:green\">Product toegevoegd</p>";
if (!empty($_GET['updated'])) echo "<p style=\"color:green\">Product bijgewerkt</p>";
if (!empty($_GET['deleted'])) echo "<p style=\"color:green\">Product verwijderd</p>";

$rows = $pdo->query("SELECT * FROM instruments ORDER BY created_at DESC")->fetchAll();

echo '<p><a href="products_add.php">+ Nieuw product toevoegen</a></p>';

echo '<table class="admin-table">';
echo '<thead><tr><th>Afbeelding</th><th>Naam</th><th>Merk</th><th>Prijs</th><th>Voorraad</th><th>Actief</th><th>Acties</th></tr></thead>';
echo '<tbody>';
foreach ($rows as $r) {
    $img = '';
    if (!empty($r['image'])) {
        $src = preg_match('#^https?://#i', $r['image']) ? esc($r['image']) : 'uploads/' . esc($r['image']);
        $img = '<img src="' . $src . '" style="max-width:80px;height:auto">';
    }
    echo '<tr style="border-top:1px solid #ddd"><td>' . $img . '</td>';
    echo '<td>' . esc($r['name']) . '</td>';
    echo '<td>' . esc($r['brand']) . '</td>';
    echo '<td>€' . number_format($r['price'],2) . '</td>';
    echo '<td>' . (int)$r['stock'] . '</td>';
    echo '<td>' . ($r['is_active'] ? 'Ja' : 'Nee') . '</td>';
    echo '<td><a href="products_edit.php?id=' . (int)$r['id'] . '">Bewerk</a> | '
        . '<form method="post" action="product_delete.php" style="display:inline" onsubmit="return confirm(\'Weet je het zeker?\')">'
        . '<input type="hidden" name="id" value="' . (int)$r['id'] . '">'
        . '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">'
        . '<button type="submit" style="background:none;border:none;color:#d00;cursor:pointer">Verwijder</button>'
        . '</form></td>';
    echo '</tr>';
}
echo '</tbody></table>';

require __DIR__ . '/../includes/footer.php';

