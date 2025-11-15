<?php include "includes/header.php"; ?>
<h2>créer un compte</h2>
<form method="post">
    <input type="text" name="name" placeholder="Nom"><br>
    <input type="text" name="email" placeholder="email"><br>
    <input type="password" name="password" placeholder="mot de passe"><br>
    <input type="submit" value="créer le compte">
</form>
<?php
if ($_POST) {
    $stmt = $pdo->prepare("insert into user(name,email,password)values(?,?,?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['password']]);
    echo "<p>compte crée ! <a href='login.php'>connexion</a></p>";
}
?>
<?php include "includes/footer.php"; ?>