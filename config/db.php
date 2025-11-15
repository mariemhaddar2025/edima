<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "parfumerie";
try {
    $pdo = new PDO("mysdl:host=$host;dbname=$dbname;charset=utf8",$user, $pass);
    $pdo->setattribute (PDO::attr_errmode, PDO::errmode_exception);
}
catch (PDOException $e) {
    die ("erreur de connexion : " . $e->getMessage());
}
?>