<?php
session_start();
require_once "../includes/db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../includes/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_GET['product_id']);

$stmt = $conn->prepare("
    DELETE FROM cart_items WHERE user_id = ? AND product_id = ?
");
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();

header("Location: ../pages/cart.php");
exit;