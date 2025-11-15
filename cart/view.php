<?php
include "../includes/header.php";
if (!isset ($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<h2>votre panier est vide.</h2>";
    include "../includes/footer.php";
    exit;
}
$id = implode(",", array_keys($_SESSION['cart']));
$stmt = $pdo->query("select  * from produits where id in ($ids)");
$produits = $stmt->fetchall();
?>
<h2>votre panier</h2>
<section>
    <?php foreach($produits as $p): ?>
        <article>
            <h3><?= $p['nom'] ?></h3>
            <p>quantité : <?= $_SESSION['cart'][$p['id']] ?></p>
            <strong>total : <?= $p['prix'] * $_SESSION['cart'][$p['id']] ?> €</strong><br>
            <a href="remove.php?id=<?= $p['id']?>"><button>retirer</button></a>
        </article>
        <?php endforeach; ?>
</section>
<?php include "../includes/footer.php"; ?>