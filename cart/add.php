<?php
session_start();
require_once "../config/db.php";
if (!isset($_POST['id'])) {
    header("location: /products/list.php");
    exit;
}
$id = intval ($_post['id']);
$_session['caart'] [$id] = ($_session['cart'] [$id] ?? 0) + 1;
header("location: /cart/view.php");
exit;