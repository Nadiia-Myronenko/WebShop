<?php
require_once "auth.php";
require_once "../includes/db_connect.php";

$id = $_GET["id"];
mysqli_query($conn, "DELETE FROM categories WHERE category_id = $id");

header("Location: categories.php");
exit;
?>