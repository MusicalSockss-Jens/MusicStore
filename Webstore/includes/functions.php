<?php
// includes/functions.php
function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function getInstruments($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM instruments WHERE is_active = 1 ORDER BY created_at DESC");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getInstrument($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM instruments WHERE id = ? LIMIT 1");
    $stmt->execute([(int)$id]);
    return $stmt->fetch();
}

function is_admin() {
    // session_start() should already be called on pages that use this
    return !empty($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}
