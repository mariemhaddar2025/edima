<?php
session_start();
require_once __DIR__ . "/../config/db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>parfumeris en ligne</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
    <header>
        <h1>parfumerie en ligne</h1>
        <nav>
            <a href="/index.php">accueil</a>
            <a href="/product/list.php">produits</a>
            <a href="/cart/view.php">panier</a>
            <?php if (isset($_session['user'])): ?>
                <a href="/logout.php">déconnexion(<?=$_session['user'] ['name']?>)</a>
                <?php else: ?>
                    <a href="/login.php">connexion</a>
                    <?php endif; ?>
        </nav>
    </header>
    <main>