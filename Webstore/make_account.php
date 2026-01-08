<?php
// make_account.php (scaffold)
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
session_start();

// Redirect logged-in users away
if (!empty($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

require __DIR__ . '/includes/header.php';

echo "<h2>Maak account</h2>";
if (!empty($_GET['msg'])) {
    echo "<p style='color:green;'>" . htmlspecialchars($_GET['msg']) . "</p>";
}
if (!empty($_GET['error'])) {
    echo "<p style='color:red;'>" . htmlspecialchars($_GET['error']) . "</p>";
}

echo "<p>Deze pagina is klaargemaakt voor een account-aanmaakformulier, maar het formulier is nog niet toegevoegd.</p>";
echo "<p>Als je klaar bent kun je hier een formulier posten naar een handler zoals <code>create_account.php</code> of <code>register_handler.php</code>.</p>";
echo "<p><a href='login.php'>Ga naar login →</a></p>";

require __DIR__ . '/includes/footer.php';
