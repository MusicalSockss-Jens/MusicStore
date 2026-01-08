<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/functions.php';
session_start();

// Simple admin guard
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    header('Location: ../login.php?error=' . urlencode('Geen toegang'));
    exit;
}

require __DIR__ . '/../includes/header.php';
?>

<h2>🛠️ Admin Panel</h2>

<div class="admin-cards">
    <a href="../home.php" class="admin-card">
        <h3 style="margin-top:0;">🌐 Bekijk site</h3>
        <p>Ga naar de startpagina van de winkel</p>
    </a>

    <a href="../instruments.php" class="admin-card">
        <h3 style="margin-top:0;">🎸 Instrumenten</h3>
        <p>Bekijk de openbare instrumentenlijst</p>
    </a>

    <a href="products.php" class="admin-card">
        <h3 style="margin-top:0;">📦 Producten</h3>
        <p>Beheer instrumenten, categorieën en afbeeldingen</p>
    </a>

    <a href="orders.php" class="admin-card">
        <h3 style="margin-top:0;">📋 Bestellingen</h3>
        <p>Bekijk en beheer klantbestellingen</p>
    </a>

    <a href="categories.php" class="admin-card">
        <h3 style="margin-top:0;">🗂️ Categorieën</h3>
        <p>Categorieën toevoegen of verwijderen</p>
    </a>

    <a href="users.php" class="admin-card">
        <h3 style="margin-top:0;">👥 Gebruikers</h3>
        <p>Beheer klantaccounts</p>
    </a>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
