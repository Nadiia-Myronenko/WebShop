<?php
require_once "auth.php";
require_once "../includes/db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];

    $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $description);
    $stmt->execute();

    header("Location: categories.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="/webshop/assets/css/styles.css">
</head>
<body>

<div class="container">
<h1>Kategorie hinzufügen</h1>

<form method="post">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Beschreibung:</label>
    <textarea name="description"></textarea>

    <button type="submit" class="btn">Speichern</button>
</form>

</div>
</body>
</html>