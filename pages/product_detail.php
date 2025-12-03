<?php
require_once '../includes/db_connect.php';
require_once '../includes/header.php';

$id = intval($_GET['id']);

$query = "SELECT * FROM products WHERE product_id = $id LIMIT 1";
$result = $conn->query($query);
$product = $result->fetch_assoc();
?>

<h1><?php echo $product['name']; ?></h1>

<?php
$image = !empty($product['image']) 
    ? "../uploads/product_images/" . $product['image']
    : "../uploads/product_images/no-image.png";
?>
<img src="<?= $image ?>" width="200">


<p><?php echo $product['description']; ?></p>
<p><strong>Preis: </strong><?php echo $product['price']; ?> €</p>

<form method="POST" action="/webshop/cart/add_to_cart.php">
    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
    <button class="btn">In den Warenkorb</button>
</form>

<?php require_once '../includes/footer.php'; ?>