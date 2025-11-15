<?php include "includes/header.php"; ?>
<h2>bienvenue dans notre boutique de parfums</h2>
<p>découvrez nos meilleures ventes et nouveautés.</p>
<?php
$stmt = $pdo->query("select * from produits order by id desc limit 3");
$produits = $stmt->fetchAll();
?>
<section>
    <?php foreach($produits as $p): ?>
        <article>
            <h3><?= $p['nom']?></h3>
            <p><?= $p['description'] ?></p>
            <strong><?= $p['prix'] ?> €</strong><br>
            <a href="/products/details.php?id=<?= $p['id']?>">
                <button>détails</button>
            </a>
        </article>
        <?php endforeach; ?>
</section>
<?php include "includes/footer.php"; ?>