<?php
/**
 * Test Database Connection
 * Bezoek deze pagina om je databaseverbinding te testen
 */
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Verbinding Testen</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #333; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .info { background: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; padding: 15px; border-radius: 4px; margin: 20px 0; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
        .step { margin: 30px 0; padding: 15px; background: #f9f9f9; border-left: 4px solid #667eea; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔧 Database Verbinding Testen</h1>

    <div class="info">
        <strong>Stap 1:</strong> Zorg dat MySQL/MariaDB draait op je computer
    </div>

    <?php
    // Test 1: Check PHP PDO extension
    echo '<h2>Test 1: PHP PDO Extension</h2>';
    if (extension_loaded('pdo') && extension_loaded('pdo_mysql')) {
        echo '<div class="success">✓ PDO en PDO MySQL extensies zijn beschikbaar</div>';
    } else {
        echo '<div class="error">✗ PDO of PDO MySQL is niet geïnstalleerd</div>';
    }

    // Test 2: Try to connect
    echo '<h2>Test 2: MySQL Verbinding</h2>';
    
    $host = '127.0.0.1';
    $db = 'music_store';
    $user = 'root';
    $pass = '';
    $charset = 'utf8mb4';
    
    try {
        $dsn = "mysql:host={$host};charset={$charset}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        $pdo = new PDO($dsn, $user, $pass, $options);
        echo '<div class="success">✓ Verbonden met MySQL Server</div>';
        echo '<p>Host: <code>' . $host . '</code></p>';
        echo '<p>Gebruiker: <code>' . $user . '</code></p>';
        
        // Test 3: Check database
        echo '<h2>Test 3: Database</h2>';
        $stmt = $pdo->query("SHOW DATABASES LIKE 'music_store'");
        $result = $stmt->fetch();
        
        if ($result) {
            echo '<div class="success">✓ Database "music_store" bestaat</div>';
            
            // Test 4: Check tables
            echo '<h2>Test 4: Tabellen</h2>';
            $pdo->exec("USE music_store");
            
            $tables = ['users', 'categories', 'instruments', 'cart', 'cart_item', 'orders', 'order_items', 'images', 'finishes', 'instrument_finishes'];
            $missing = [];
            
            foreach ($tables as $table) {
                $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
                if (!$stmt->fetch()) {
                    $missing[] = $table;
                }
            }
            
            if (empty($missing)) {
                echo '<div class="success">✓ Alle tabellen zijn aanwezig</div>';
                echo '<p>Database is klaar voor gebruik!</p>';
                echo '<p><a href="index.php" style="color: #667eea; text-decoration: none; font-weight: bold;">← Ga naar homepage</a></p>';
            } else {
                echo '<div class="error">✗ Deze tabellen ontbreken:</div>';
                echo '<ul style="color: #721c24;">';
                foreach ($missing as $table) {
                    echo '<li>' . htmlspecialchars($table) . '</li>';
                }
                echo '</ul>';
                echo '<div class="step"><strong>Oplossing:</strong> Importeer het bestand <code>data/db-setup.sql</code> in phpMyAdmin</div>';
            }
        } else {
            echo '<div class="error">✗ Database "music_store" bestaat niet</div>';
            echo '<div class="step">
                <strong>Stap 2a: Database aanmaken via phpMyAdmin</strong>
                <ol>
                    <li>Open <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a></li>
                    <li>Klik op "New" aan de linkerkant</li>
                    <li>Typ als databasenaam: <code>music_store</code></li>
                    <li>Klik "Create"</li>
                    <li>Selecteer de <code>music_store</code> database</li>
                    <li>Ga naar "Import"</li>
                    <li>Kies het bestand <code>data/db-setup.sql</code></li>
                    <li>Klik "Import"</li>
                </ol>
            </div>';
        }
    } catch (PDOException $e) {
        echo '<div class="error">✗ Kan niet verbinden met MySQL</div>';
        echo '<p><strong>Fout:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
        
        echo '<div class="step">
            <strong>Mogelijke oorzaken:</strong>
            <ul>
                <li>MySQL/MariaDB draait niet (start XAMPP Control Panel)</li>
                <li>Verkeerde host/poort ingesteld</li>
                <li>MySQL service is niet actief</li>
            </ul>
        </div>';
        
        echo '<div class="step">
            <strong>Oplossing:</strong>
            <ol>
                <li>Open XAMPP Control Panel</li>
                <li>Klik "Start" bij Apache</li>
                <li>Klik "Start" bij MySQL</li>
                <li>Vernieuw deze pagina (F5)</li>
            </ol>
        </div>';
    }
    ?>

    <div class="step">
        <strong>Databasegegevens Configuratie:</strong>
        <p>Als je andere logingegevens hebt, pas deze aan in <code>classes/Db.php</code>:</p>
        <pre style="background: #f4f4f4; padding: 10px; border-radius: 4px; overflow-x: auto;">
private $host = '127.0.0.1';    // Server
private $db = 'music_store';     // Database naam
private $user = 'root';          // MySQL gebruiker
private $pass = '';              // MySQL wachtwoord
        </pre>
    </div>

</div>
</body>
</html>
