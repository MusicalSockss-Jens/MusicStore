<?php
require __DIR__ . '/inc/bootstrap.php';

if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($password_confirm)) {
        $error = 'Alle velden zijn verplicht.';
    } elseif ($password !== $password_confirm) {
        $error = 'Wachtwoorden komen niet overeen.';
    } elseif (strlen($password) < 5) {
        $error = 'Wachtwoord moet minstens 5 karakters lang zijn.';
    } else {
        $userId = $userObj->create($name, $email, $password);
        if ($userId) {
            $success = 'Account succesvol aangemaakt! <a href="login.php">Inloggen</a>';
        } else {
            $error = 'Dit e-mailadres is al in gebruik.';
        }
    }
}

require __DIR__ . '/inc/header.php';
?>

<h2>Registreren</h2>

<?php if ($error): ?>
    <div style="background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 12px 15px; border-radius: 4px; margin: 15px 0;">
        <?php echo esc($error); ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px 15px; border-radius: 4px; margin: 15px 0;">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<form method="POST" style="max-width: 400px; background: white; padding: 25px; border-radius: 8px; border: 1px solid #ddd;">
    <label>
        Volledige naam:
        <input type="text" name="name" required style="width: 100%; padding: 10px 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;">
    </label>

    <label style="display: block; margin-top: 15px;">
        E-mailadres:
        <input type="email" name="email" required style="width: 100%; padding: 10px 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;">
    </label>

    <label style="display: block; margin-top: 15px;">
        Wachtwoord (min. 5 karakters):
        <input type="password" name="password" required style="width: 100%; padding: 10px 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;">
    </label>

    <label style="display: block; margin-top: 15px;">
        Bevestig wachtwoord:
        <input type="password" name="password_confirm" required style="width: 100%; padding: 10px 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;">
    </label>

    <button type="submit" style="margin-top: 20px; padding: 12px 24px; background: #667eea; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%;">
        Account aanmaken
    </button>
</form>

<p style="margin-top: 20px;">Al een account? <a href="login.php">Inloggen</a></p>

<?php require __DIR__ . '/inc/footer.php'; ?>
