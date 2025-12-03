<?php
require_once "auth.php";
require_once "../includes/db_connect.php";

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="/webshop/assets/css/styles.css">
</head>
<body>

<div class="container">
<h1>Kategorien verwalten</h1>

<a class="btn" href="category_add.php">+ Neue Kategorie</a>
<a class="btn" href="dashboard.php">Zurück zu Dashboard - Menu</a>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Beschreibung</th>
        <th>Aktion</th>
    </tr>

    <?php while ($c = mysqli_fetch_assoc($categories)): ?>
    <tr>
        <td><?= $c['category_id'] ?></td>
        <td><?= $c['name'] ?></td>
        <td><?= $c['description'] ?></td>
        <td>
            <a class="btn" href="category_edit.php?id=<?= $c['category_id'] ?>">Bearbeiten</a>
            <a class="btn" href="category_delete.php?id=<?= $c['category_id'] ?>" onclick="return confirm('Wirklich löschen?')">Löschen</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>