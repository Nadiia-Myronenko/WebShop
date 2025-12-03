<?php
require_once "auth.php";
require_once "../includes/db_connect.php";

$result = mysqli_query($conn, "
    SELECT p.*, c.name AS category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.category_id
    ORDER BY p.product_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="/webshop/assets/css/styles.css">
</head>
<body>

<div class="container">
<h1>Produkte verwalten</h1>

<a class="btn" href="product_add.php">+ Neues Produkt</a>
<a class="btn" href="dashboard.php">Zurück zu Dashboard - Menu</a>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Bild</th>
        <th>Name</th>
        <th>Kategorie</th>
        <th>Preis</th>
        <th>Aktion</th>
    </tr>

    <?php while ($p = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $p['product_id'] ?></td>

        <?php
            $image = !empty($p['image']) 
                ? "/webshop/uploads/product_images/" . $p['image']
                : "/webshop/uploads/product_images/no-image.png";
        ?>

        <td><img src="<?= $image ?>" width="60" style="border:1px solid #ccc; border-radius:4px;"></td>
        <td><?= $p['name'] ?></td>
        <td><?= $p['category_name'] ?></td>
        <td><?= number_format($p['price'], 2) ?> €</td>
        <td>
            <a class="btn" href="product_edit.php?id=<?= $p['product_id'] ?>">Bearbeiten</a>
            <a class="btn" href="product_delete.php?id=<?= $p['product_id'] ?>" onclick="return confirm('Wirklich löschen?')">Löschen</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

</body>
</html>