<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/header.php';
?>

<section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px 20px; text-align: center; margin: -20px -20px 30px -20px;">
    <h2 style="font-size: 2.5em; margin: 0 0 10px 0;">Welkom bij Music Store</h2>
    <p style="font-size: 1.2em; margin: 0;">De beste keuze voor professionele muziekinstrumenten</p>
</section>

<section style="margin: 40px 0;">
    <h3>Populaire Categorieën</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;">
        <?php
        $categories = $productObj->getCategories();
        foreach ($categories as $cat):
        ?>
            <a href="shop.php?category=<?php echo $cat['id']; ?>" style="text-decoration: none; color: inherit;">
                <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid #ddd; text-align: center; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'" onmouseout="this.style.transform=''; this.style.boxShadow=''">
                    <h4><?php echo esc($cat['name']); ?></h4>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section style="margin: 40px 0; background: white; padding: 30px; border-radius: 8px; border: 1px solid #ddd;">
    <h3>Waarom Music Store?</h3>
    <ul style="line-height: 2; margin-left: 20px;">
        <li>✅ Grote selectie professionele instrumenten</li>
        <li>✅ Snelle bezorging in heel Nederland</li>
        <li>✅ Gegarandeerde kwaliteit</li>
        <li>✅ Deskundig advies beschikbaar</li>
        <li>✅ Veilig online winkelen</li>
    </ul>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
