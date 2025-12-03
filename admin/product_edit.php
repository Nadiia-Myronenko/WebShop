<?php
session_start();
require_once "../includes/db_connect.php";

// Prüfen, ob Admin eingeloggt
if(!isset($_SESSION['admin'])){
    header("Location: ../admin/login.php");
    exit;
}

// Produkt-ID aus GET
$product_id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM products WHERE product_id=$product_id");
$product = $result->fetch_assoc();

if(!$product){
    echo "Produkt nicht gefunden.";
    exit;
}

// Formular verarbeiten
if(isset($_POST['update'])){
    $name = $conn->real_escape_string($_POST['name']);
    $price = floatval($_POST['price']);

    $image_name = $product['image']; // Standard: altes Bild

    // Bild hochladen, wenn eins ausgewählt
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $tmp_name = $_FILES['image']['tmp_name'];
        $image_name = time() . '_' . basename($_FILES['image']['name']); // eindeutiger Name
        $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/webshop/uploads/product_images/";
        $target_file = $target_dir . $image_name;

        if(move_uploaded_file($tmp_name, $target_file)){
            // Altes Bild löschen
            if($product['image'] && file_exists($target_dir . $product['image'])){
                unlink($target_dir . $product['image']);
            }
        } else {
            echo "Fehler beim Hochladen des Bildes.";
        }
    }

    // DB aktualisieren
    $sql = "UPDATE products SET name='$name', price=$price, image='$image_name' WHERE product_id=$product_id";
    if($conn->query($sql)){
        echo "Produkt erfolgreich aktualisiert.<br>";
        echo '<a href="products.php">Zurück zu Produkten</a>';
    } else {
        echo "Fehler: " . $conn->error;
    }
}
?>

<h1>Produkt bearbeiten</h1>
<form method="post" enctype="multipart/form-data">
    Name: <input type="text" name="name" value="<?= $product['name'] ?>"><br>
    Preis: <input type="text" name="price" value="<?= $product['price'] ?>"><br>
    Bild: <input type="file" name="image"><br>
    <button type="submit" name="update">Speichern</button>
</form>