<?php
// setup_db.php
// Run this once to create/ensure the 'instruments' table and columns exist.
require __DIR__ . '/includes/db.php';

try {
    // Create table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS instruments (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(255) NOT NULL,
      brand VARCHAR(255),
      price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
      is_active TINYINT(1) NOT NULL DEFAULT 1,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Required additional columns
    $required = [
        'description' => 'TEXT NULL',
        'sku' => 'VARCHAR(64) NULL',
        'stock' => 'INT NOT NULL DEFAULT 0',
        'image' => 'VARCHAR(255) NULL'
    ];

    foreach ($required as $col => $definition) {
        $stmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'instruments' AND COLUMN_NAME = ?");
        $stmt->execute([getenv('DB_NAME') ?: 'music_store', $col]);
        $exists = $stmt->fetch();
        if (!$exists) {
            $pdo->exec("ALTER TABLE instruments ADD COLUMN `" . str_replace('`', '``', $col) . "` " . $definition);
            echo "Added column: " . htmlspecialchars($col) . "<br>";
        } else {
            echo "Column exists: " . htmlspecialchars($col) . "<br>";
        }
    }

    echo "Setup complete. You can remove or protect this file now.<br>";
} catch (PDOException $e) {
    echo "Setup failed: " . htmlspecialchars($e->getMessage());
}

// Disable file to prevent accidental re-run
file_put_contents(__FILE__, "<?php\n// setup_db.php - DISABLED\nhttp_response_code(403);\necho 'This script has been disabled. Remove or restore from VCS to run.';\nexit;\n");

