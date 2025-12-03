<?php
require_once "auth.php";
require_once "../includes/db_connect.php";

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $description = $_POST["description"];
    $category_id = $_POST["category_id"];

    // Bild upload
    $image = "";
    if (!empty($_FILES["image"]["name"])) {
        $image = time() . "_" . $_FILES["image"]["name"];
        move_uploaded_file($_FILES["image"]["tmp_name"], "../uploads/" . $image);
    }

    $stmt = $conn->prepare("INSERT INTO products (name, price, description, image, category_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdssi", $name, $price, $description, $image, $category_id);
    $stmt->execute();

    header("Location: products.php");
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
<h1>Neues Produkt hinzufügen</h1>

<form method="post" enctype="multipart/form-data">
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Preis (€):</label>
    <input type="number" name="price" step="0.01" required>

    <label>Beschreibung:</label>
    <textarea name="description" required></textarea>

    <label>Kategorie:</label>
    <select name="category_id" required>
        <?php while ($c = mysqli_fetch_assoc($categories)): ?>
            <option value="<?= $c['category_id'] ?>"><?= $c['name'] ?></option>
        <?php endwhile; ?>
    </select>

    <label>Bild:</label>
    <input type="file" name="image">

    <button type="submit" class="btn">Speichern</button>
</form>
</div>
</body>
</html>