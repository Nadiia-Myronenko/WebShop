<?php
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

// Neue Artikel
$newProducts = $conn->query("SELECT * FROM products WHERE is_new = 1 LIMIT 6");

// Angebote
$offers = $conn->query("SELECT * FROM products WHERE is_offer = 1 LIMIT 6");
?>

<h1>Willkommen im ZYX</h1>

<h2>Neue Artikel</h2>
<div class="products">
<?php while($row = $newProducts->fetch_assoc()): ?>
    <div class="product">
        <img src="uploads/product_images/<?php echo $row['image']; ?>" width="120">
        <p><?php echo $row['name']; ?></p>
        <a href="pages/product_detail.php?id=<?php echo $row['product_id']; ?>">Details</a>
    </div>
<?php endwhile; ?>
</div>

<h2>Angebote</h2>
<div class="products">
<?php while($row = $offers->fetch_assoc()): ?>
    <div class="product">
        <img src="uploads/product_images/<?php echo $row['image']; ?>" width="120">
        <p><?php echo $row['name']; ?></p>
        <a href="pages/product_detail.php?id=<?php echo $row['product_id']; ?>">Details</a>
    </div>
<?php endwhile; ?>
</div>

<?php require_once 'includes/footer.php'; ?>