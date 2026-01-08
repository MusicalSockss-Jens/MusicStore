<?php
require __DIR__ . '/inc/bootstrap.php';

if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$error = '';
// Show messages from redirects (e.g., access denied)
if (!empty($_GET['error'])) {
    $error = $_GET['error'];
}
$infoMsg = '';
if (!empty($_GET['msg'])) {
    $infoMsg = $_GET['msg'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Alle velden zijn verplicht.';
    } else {
        $user = $userObj->verify($email, $password);
        if ($user) {
            // merge guest cart into user cart
            $guestItems = $cart->getContents();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['is_admin'] = (strtoupper($user['Admin'] ?? '') === 'Y');
            $_SESSION['email'] = $user['email'] ?? '';

            $userCart = new Cart($db, $user['id']);
            foreach ($guestItems as $item) {
                $userCart->addItem($item['instrument_id'], $item['quantity']);
            }
            // clear guest cart data and refresh count
            if (isset($_SESSION['guest_cart'])) {
                unset($_SESSION['guest_cart']);
            }
            $_SESSION['cart_count'] = $userCart->getItemCount();
            header('Location: account.php');
            exit;
        } else {
            $error = 'E-mailadres of wachtwoord onjuist.';
        }
    }
}

require __DIR__ . '/inc/header.php';
?>

<h2>Login</h2>

<?php if ($error): ?>
    <div style="background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 12px 15px; border-radius: 4px; margin: 15px 0;">
        <?php echo esc($error); ?>
    </div>
<?php endif; ?>

<form method="POST" style="max-width: 400px; background: white; padding: 25px; border-radius: 8px; border: 1px solid #ddd;">
    <label>
        E-mailadres:
        <input type="email" name="email" required style="width: 100%; padding: 10px 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;">
    </label>

    <label style="display: block; margin-top: 15px;">
        Wachtwoord:
        <input type="password" name="password" required style="width: 100%; padding: 10px 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;">
    </label>

    <button type="submit" style="margin-top: 20px; padding: 12px 24px; background: #667eea; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%;">
        Inloggen
    </button>
</form>

<p style="margin-top: 20px;">Nog geen account? <a href="signup.php">Registreer hier</a></p>

<?php require __DIR__ . '/inc/footer.php'; ?>
