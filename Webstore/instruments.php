<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/header.php';

$instruments = getInstruments($pdo);

echo "<h2>Instrumenten</h2>";
if ($instruments) {
    echo "<ul>";
    foreach ($instruments as $i) {
        echo "<li>";
        if (!empty($i['image'])) {
            $src = preg_match('#^https?://#i', $i['image']) ? esc($i['image']) : 'uploads/' . esc($i['image']);
            echo "<a href='product.php?id=" . (int)$i['id'] . "'><img src='" . $src . "' class='thumb' alt=''></a> ";
        }
        echo "<a href='product.php?id=" . (int)$i['id'] . "'><strong>" . esc($i['name']) . "</strong></a> - " . esc($i['brand']) . " - €" . number_format($i['price'],2);
        echo "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Geen instrumenten beschikbaar.</p>";
}

require __DIR__ . '/includes/footer.php';
