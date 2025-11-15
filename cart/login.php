<?php include "includes/header.php"; ?>
<h2>connexion</h2>
<form method="post">
    <input type="text" name="email" placeholder="Email"><br>
    <input type="password" name="password" placeholder="mot de passe"><br>
    <input type="submit" placeholder="connexion">
</form>
<?php
if ($_POST) {
    $email = $_POST['email'];
    $mdp = $_POST['password'];
    $stmt = $pdo->prepare("select * from users where email = ? and password = ?");
    $stmt ->execute ([$email, $mdp]);
    $user = $stmt->fetch();
    if ($user){
        $_session['user'] = $user;
        header("location: index.php");
        exit;
    }
    else{
        echo "<p style='color:red'>identifiants incorrects.</p>";
    }
}
?>
<?php include "includes/footer.php"; ?>