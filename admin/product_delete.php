<?php
require_once "auth.php";
require_once "../includes/db_connect.php";

$id = $_GET["id"];

$stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
$stmt->execute([$id]);

header("Location: products.php");
exit;
?>