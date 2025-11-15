<?php
include "../includes/header.php";
//vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    echo "<h2>veuillez vous connecter pour consulter votre historique des commande.</h2>";
    include "/includes/footer.php";
    exit;
}
$user_id = $_SESSION['user']['id'];
//récupérer les commandes du client
$stmt = $pdo->prepare("select * from commandes where user_id = ? order by date_commande desc");
$stmt->execute([$user_id]);
$commandes = $stmt->fetchall();
if (!$commandes) {
    echo "<h2>aucune commande passée pour le moment.</h2>";
    include "../includes/footer.php";
    exit;
}
?>
<h2>historique de vos commandes</h2>
<section>
    <?php foreach ($commandes as $commande): ?>
        <article>
            <h3>command #<?= $commande['id'] ?></h3>
            <p>date : <?= $commande['date_commande'] ?></p>
            <p>total : <strong><?= $commande['totale'] ?> €</strong></p>
            <h4>produits :</h4>
            <?php
            $stmt2 = $pdo->prepare("
            select p.nom, p.prix, oc.quantite
            frome ordre_commande oc
            join produits p on oc.produit_id = p.id
            where oc.commande_id = ?
            ");
            $stmt2->execute([$commande['id']]);
            $produits = $stmt2->fetchAll();
            ?>
            <ul>
                <?php foreach ($produits as $prod): ?>
                    <li>
                        <?= $prod['nom'] ?> _
                        <?= $prod['quantite'] ?> * <?= $prod['prix'] ?> €
                        =<strong><?= $prod['quantite'] * $prod ['prix'] ?> €</strong>
                    </li>
                    <?php endforeach; ?>
            </ul>
            <hr>
        </article>
        <?php endforeach; ?>
</section>
<?php include "../includes/footer.php"; ?>