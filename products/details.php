<?php include "../includes/header.php"; ?>
<?php
if (!isset($_GET['id'])) {
    echo "produit introuvable";
    exit;
}
$id = intval($_GET['id']);
$stmt = $pdo->prepare("select * from produits where id = ?");
$produit = $stmt->fetch();
if (!$produit) {
    echo "produit introuvable";
    exit;
}
?>
<h2><?= $produit['nom'] ?><h2>
    <p><?= $produit['description'] ?></p>
    <strong><?= $produit['prix'] ?> €</strong>
    <form action="/cart/add.php" method="post">
        <input type="hidden" name="id" value="<?= $produit['id']?>">
        <button type="submit">ajouter au panier</button>
    </form>
    <?php include "../includes/footer.php"; ?>