<?php include "../includes/header.php"; ?>
<h2>nos parfums</h2>
<?php
$stmt = $pdo-> query("select * from produits");
$produits = $stmt->fetchAll();
?>
<section>
    <?php foreach($produits as $p): ?>
        <article>
            <h3><?= $p['nom'] ?></h3>
            <p><?= $p['description'] ?></p>
            <strong><?= $p['prix'] ?> €</strong><br>
            <a href="detail.php?id=<?= $p['id'] ?>"><button>voir</button></a>
        </article>
        <?php endforeach; ?>
</section>
<?php include "../includes/footer.php"; ?>