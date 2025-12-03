<?php
require_once '../includes/db_connect.php';
require_once '../includes/header.php';

$results = [];
if(isset($_GET['q'])) {
    $q = $conn->real_escape_string($_GET['q']);

    $query = "
    SELECT p.*, c.name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    WHERE p.name LIKE '%$q%' OR p.description LIKE '%$q%'
";
    $results = $conn->query($query);
}
?>

<h1>Artikelsuche</h1>

<form>
    <input type="text" name="q" placeholder="Suche..." value="<?php echo $_GET['q'] ?? ''; ?>">
    <button><svg width="12" height="12" fill="#fff" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"/></svg> Suchen</button>
</form>

<?php if(isset($_GET['q'])): ?>
    <h2>Suchergebnisse für "<?php echo $_GET['q']; ?>"</h2>
    <div class="products">
    <?php while($row = $results->fetch_assoc()): ?>
        <div class="product">
        <?php
        // Bild prüfen: wenn leer → Platzhalter
        $imagePath = !empty($row['image'])
            ? "../uploads/product_images/" . $row['image']
            : "../uploads/product_images/no-image.png";
        ?>
            <img src="<?php echo $imagePath; ?>" width="120">
            <p><?php echo $row['name']; ?></p>
            <p>Kategorie: <?php echo $row['name']; ?></p>
        <a href="product_detail.php?id=<?php echo $row['product_id']; ?>">Details</a>
        </div>
    <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>