<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
session_start();
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    header('Location: login.php?error=' . urlencode('Geen toegang')); exit;
}

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require __DIR__ . '/includes/header.php';

if (!empty($_GET['added'])) {
    echo "<p><strong>Instrument toegevoegd ✅</strong></p>";
}
if (!empty($_GET['error'])) {
    echo "<p style='color:red;'><strong>" . htmlspecialchars($_GET['error']) . "</strong></p>";
}

echo '<h2>Admin - Nieuwe instrument toevoegen</h2>';
echo '<form method="post" action="add_instrument.php">'
    . '<label>Naam: <input type="text" name="name" required></label><br>'
    . '<label>Merk: <input type="text" name="brand"></label><br>'
    . '<label>Prijs: <input type="text" name="price" required></label><br>'
    . '<label>Beschrijving: <textarea name="description"></textarea></label><br>'
    . '<label>Voorraad: <input type="number" name="stock" min="0"></label><br>'
    . '<label>Afbeelding URL (link only): <input type="url" name="image_url" placeholder="https://example.com/image.jpg" required></label><br>'
    . '<label>Actief: <input type="checkbox" name="is_active" checked></label><br>'
    . '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">'
    . '<button type="submit" name="add_instrument">Voeg toe</button>'
    . '</form>';  

require __DIR__ . '/includes/footer.php';
