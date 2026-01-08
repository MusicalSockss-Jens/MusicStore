<?php
/**
 * Database Connection Class
 */
class Db {
    private $host = '127.0.0.1';
    private $db = 'music_store';
    private $user = 'root';
    private $pass = '';
    private $charset = 'utf8mb4';
    private $pdo;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            $this->handleConnectionError($e);
        }
    }

    private function handleConnectionError($e) {
        $errorCode = $e->getCode();
        $errorMsg = $e->getMessage();
        
        $html = '<!DOCTYPE html><html lang="nl"><head><meta charset="utf-8"><title>Databasefout</title>';
        $html .= '<style>body{font-family:Arial;margin:40px;background:#f5f5f5;}';
        $html .= '.error{max-width:600px;margin:0 auto;background:white;padding:30px;border-radius:8px;}';
        $html .= '.error h1{color:#dc3545;}';
        $html .= '.box{background:#f8d7da;border:1px solid #f5c6cb;color:#721c24;padding:15px;border-radius:4px;margin:20px 0;}';
        $html .= 'code{background:#f4f4f4;padding:2px 6px;border-radius:3px;}';
        $html .= '.step{margin:20px 0;padding:15px;background:#f9f9f9;border-left:4px solid #dc3545;}';
        $html .= 'a{color:#0066cc;text-decoration:none;}a:hover{text-decoration:underline;}</style></head><body>';
        $html .= '<div class="error"><h1>❌ Databaseverbindingsfout</h1>';
        $html .= '<div class="box"><strong>Fout:</strong> ' . htmlspecialchars($errorMsg) . '</div>';
        
        if (strpos($errorMsg, '2054') !== false || strpos($errorMsg, 'authentication method') !== false) {
            $html .= '<h3>Mogelijke oorzaak: Database bestaat niet of draait niet</h3>';
        }
        
        $html .= '<div class="step"><strong>Stap 1:</strong> Test je verbinding<br>';
        $html .= '<a href="test-connection.php" style="color:#0066cc;font-weight:bold;">Klik hier om de databaseverbinding te testen →</a></div>';
        
        $html .= '<div class="step"><strong>Stap 2:</strong> XAMPP starten<br>';
        $html .= '<ol><li>Open XAMPP Control Panel</li>';
        $html .= '<li>Klik "Start" bij <strong>Apache</strong></li>';
        $html .= '<li>Klik "Start" bij <strong>MySQL</strong></li>';
        $html .= '<li>Refresh deze pagina (Ctrl+F5)</li></ol></div>';
        
        $html .= '<div class="step"><strong>Stap 3:</strong> Database setup<br>';
        $html .= '<ol><li>Open <a href="http://localhost/phpmyadmin" target="_blank">phpMyAdmin</a></li>';
        $html .= '<li>Maak een database aan genaamd <code>music_store</code></li>';
        $html .= '<li>Importeer <code>data/db-setup.sql</code></li>';
        $html .= '<li>Refresh deze pagina</li></ol></div>';
        
        $html .= '<h3>Databasegegevens controleren:</h3>';
        $html .= '<p>Pas deze waarden aan in <code>classes/Db.php</code> als nodig:</p>';
        $html .= '<pre style="background:#f4f4f4;padding:10px;border-radius:4px;overflow-x:auto;">';
        $html .= 'Host: ' . htmlspecialchars($this->host) . "\n";
        $html .= 'Database: ' . htmlspecialchars($this->db) . "\n";
        $html .= 'Gebruiker: ' . htmlspecialchars($this->user) . "\n";
        $html .= 'Wachtwoord: ' . ($this->pass ? '***' : '[leeg]') . "\n";
        $html .= 'Charset: ' . htmlspecialchars($this->charset) . '</pre>';
        
        $html .= '</div></body></html>';
        
        die($html);
    }

    public function getPDO() {
        return $this->pdo;
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll();
    }

    public function fetchOne($sql, $params = []) {
        return $this->query($sql, $params)->fetch();
    }

    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $this->query($sql, array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function update($table, $data, $where, $whereParams = []) {
        $set = implode(', ', array_map(fn($key) => "$key = ?", array_keys($data)));
        $sql = "UPDATE $table SET $set WHERE $where";
        $params = array_merge(array_values($data), $whereParams);
        $this->query($sql, $params);
    }

    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM $table WHERE $where";
        $this->query($sql, $params);
    }
}
?>
