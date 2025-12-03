<?php
require_once "auth.php";
require_once "../includes/db_connect.php";

$id = $_GET["id"];
$category = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM categories WHERE category_id = $id"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];

    $stmt = $conn->prepare("UPDATE categories SET name=?, description=? WHERE category_id=?");
    $stmt->bind_param("ssi", $name, $description, $id);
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
<h1>Kategorie bearbeiten</h1>

<form method="post">
    <label>Name:</label>
    <input type="text" name="name" value="<?= $category['name'] ?>" required>

    <label>Beschreibung:</label>
    <textarea name="description"><?= $category['description'] ?></textarea>

    <button type="submit" class="btn">Speichern</button>
</form>

</div>

</body>
</html>