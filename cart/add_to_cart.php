<?php
session_start();
require_once "../includes/db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../includes/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);

// Prüfen ob schon im Warenkorb
$stmt = $conn->prepare("
    SELECT quantity 
    FROM cart_items 
    WHERE user_id = ? AND product_id = ?
");
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Menge erhöhen
    $update = $conn->prepare("
        UPDATE cart_items 
        SET quantity = quantity + 1 
        WHERE user_id = ? AND product_id = ?
    ");
    $update->bind_param("ii", $user_id, $product_id);
    $update->execute();

} else {
    // Neues Produkt hinzufügen
    $insert = $conn->prepare("
        INSERT INTO cart_items (user_id, product_id, quantity)
        VALUES (?, ?, 1)
    ");
    $insert->bind_param("ii", $user_id, $product_id);
    $insert->execute();
}

header("Location: ../pages/cart.php");
exit;