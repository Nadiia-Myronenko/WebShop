<?php
require_once "auth.php"; 
require_once "../includes/db_connect.php";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/webshop/assets/css/styles.css">
</head>
<body>

<div class="container">
    <h1>Admin Dashboard</h1>

    <p>Willkommen zurück!</p>

    <a class="btn" href="products.php">Produkte verwalten</a>
    <a class="btn" href="categories.php">Kategorien verwalten</a>
    <a class="btn" href="backup.php"><span>Datenbank-Backup</span>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M14 10v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-3"/>
        <polyline points="5 6 8 9 11 6"/>
        <line x1="8" y1="9" x2="8" y2="1"/>
    </svg></a>
    <a class="btn" href="../includes/logout.php">Logout</a>
</div>

</body>
</html>