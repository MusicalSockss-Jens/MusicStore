<?php
require __DIR__ . '/../inc/bootstrap.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../index.php');
    exit;
}

$message = '';
$error = '';

// Handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        $error = 'Naam is verplicht.';
    } else {
        $slugVal = slug($name);
        // Ensure uniqueness
        $existing = $db->fetchOne('SELECT id FROM categories WHERE slug = ?', [$slugVal]);
        $i = 2;
        $base = $slugVal;
        while ($existing) {
            $slugVal = $base . '-' . $i;
            $existing = $db->fetchOne('SELECT id FROM categories WHERE slug = ?', [$slugVal]);
            $i++;
        }
        $db->insert('categories', [
            'name' => $name,
            'slug' => $slugVal
        ]);
        $message = 'Categorie toegevoegd.';
    }
}

// Handle delete
if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // prevent delete if used? keep simple: allow
    $db->delete('categories', 'id = ?', [$id]);
    header('Location: categories.php');
    exit;
}

$cats = $productObj->getCategories();
require __DIR__ . '/../inc/header.php';
?>

<h2>Categorieën</h2>

<?php if ($message): ?><div class="message-success"><?php echo esc($message); ?></div><?php endif; ?>
<?php if ($error): ?><div class="message-error"><?php echo esc($error); ?></div><?php endif; ?>

<section style="display:grid;grid-template-columns:1fr 2fr;gap:20px;">
    <div style="background:#fff;padding:20px;border:1px solid #ddd;border-radius:8px;">
        <h3>Nieuwe categorie</h3>
        <form method="POST">
            <input type="hidden" name="action" value="create">
            <label>Naam<br><input type="text" name="name" required></label><br>
            <button type="submit" style="margin-top:10px;">Opslaan</button>
        </form>
    </div>

    <div style="background:#fff;padding:20px;border:1px solid #ddd;border-radius:8px;">
        <h3>Bestaande categorieën</h3>
        <?php if (empty($cats)): ?>
            <p>Geen categorieën.</p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="padding: 10px; text-align:left; border-bottom:1px solid #ddd;">Naam</th>
                        <th style="padding: 10px; text-align:left; border-bottom:1px solid #ddd;">Slug</th>
                        <th style="padding: 10px; text-align:center; border-bottom:1px solid #ddd;">Acties</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cats as $c): ?>
                        <tr style="border-bottom:1px solid #eee;">
                            <td style="padding:10px;"><?php echo esc($c['name']); ?></td>
                            <td style="padding:10px; color:#666;"><?php echo esc($c['slug']); ?></td>
                            <td style="padding:10px; text-align:center;">
                                <a href="categories.php?action=delete&id=<?php echo $c['id']; ?>" style="color:red; text-decoration:none;" onclick="return confirm('Verwijder deze categorie?');">Verwijder</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/../inc/footer.php'; ?>
