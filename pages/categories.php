<?php
require_once '../includes/db_connect.php';
require_once '../includes/header.php';

$query = "SELECT * FROM categories";
$result = $conn->query($query);
?>

<h1>Kategorien</h1>

<ul class="category-list">
<?php while($row = $result->fetch_assoc()): ?>
    <li class="category-item">
        <a href="products.php?category=<?php echo $row['category_id']; ?>" class = "btn"><?php echo $row['name']; ?></a>
    </li>
<?php endwhile; ?>
</ul>

<?php require_once '../includes/footer.php'; ?>