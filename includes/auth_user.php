<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /webshop/includes/login.php");
    exit;
}
?>