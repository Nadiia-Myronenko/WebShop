<?php
require_once '../includes/db_connect.php';
require_once '../includes/header.php';

// Kategorie aus URL holen (wenn vorhanden)
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Basis‐SQL
$query = "SELECT p.*, c.name AS category_name 
          FROM products p
          LEFT JOIN categories c ON p.category_id = c.category_id";

// Wenn Kategorie gewählt → WHERE hinzufügen
if ($category_id > 0) {
    $query .= " WHERE p.category_id = $category_id";
}

$result = $conn->query($query);
?>

<h1>
<?php echo $category_id > 0 ? "Produkte aus Kategorie" : "Alle Produkte"; ?>
</h1>

<div class="products">
<?php while($row = $result->fetch_assoc()): ?>

    <?php
    // Bild prüfen
    $imagePath = !empty($row['image'])
        ? "../uploads/product_images/" . $row['image']
        : "../uploads/product_images/no-image.png";
    ?>

    <div class="product">
        <img src="<?php echo $imagePath; ?>" width="120">
        <p><strong><?php echo $row['name']; ?></strong></p>
        <p>Kategorie:<br><?php echo $row['category_name']; ?></p>
        <a href="product_detail.php?id=<?php echo $row['product_id']; ?>">Details</a>
    </div>

<?php endwhile; ?>
</div>

<?php require_once '../includes/footer.php'; ?>