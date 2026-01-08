<?php
/**
 * Bootstrap file - Initialize all classes and sessions
 */
session_start();

// Database connection
require_once __DIR__ . '/../classes/Db.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/Cart.php';
require_once __DIR__ . '/../classes/User.php';

// Initialize database
$db = new Db();

// Initialize classes
$productObj = new Product($db);
$userObj = new User($db);

// Initialize cart (guest or logged-in) and keep cart_count in session
$cart = new Cart($db, $_SESSION['user_id'] ?? null);
$_SESSION['cart_count'] = $cart->getItemCount();

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    global $userObj;
    if (isLoggedIn()) {
        return $userObj->getById($_SESSION['user_id']);
    }
    return null;
}

function isAdmin() {
    global $userObj;
    if (isLoggedIn()) {
        return $userObj->isAdmin($_SESSION['user_id']);
    }
    return false;
}

function slug($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = preg_replace('~-+~', '-', $text);
    $text = trim($text, '-');
    return strtolower($text);
}

function esc($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>
