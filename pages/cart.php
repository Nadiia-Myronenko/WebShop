<?php
session_start();
require_once "../includes/db_connect.php";
require_once "../includes/header.php";

// BESTELLUNG ABSCHLIESSEN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {

    if (!isset($_SESSION['user_id'])) {
        $error = "Bitte einloggen, um eine Bestellung abzuschließen.";
    } else {

        $user_id = $_SESSION['user_id'];

        // Warenkorb laden
        $sql = "
            SELECT c.product_id, c.quantity, p.price
            FROM cart_items c
            JOIN products p ON c.product_id = p.product_id
            WHERE c.user_id = ?
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $cart_items = $stmt->get_result();

        if ($cart_items->num_rows == 0) {
            $error = "Ihr Warenkorb ist leer.";
        } else {

            // Gesamtpreis berechnen
            $total_price = 0;
            while ($i = $cart_items->fetch_assoc()) {
                $total_price += $i['price'] * $i['quantity'];
            }

            // Bestellung speichern
            $order_sql = "INSERT INTO orders (user_id, total_price) VALUES (?, ?)";
            $order_stmt = $conn->prepare($order_sql);
            $order_stmt->bind_param("id", $user_id, $total_price);
            $order_stmt->execute();

            $order_id = $conn->insert_id;

            // cart_items erneut laden (für order_items)
            $stmt->execute();
            $cart_items = $stmt->get_result();

            // Bestellpositionen speichern
            $item_sql = "
                INSERT INTO order_items (order_id, product_id, quantity, price)
                VALUES (?, ?, ?, ?)
            ";
            $item_stmt = $conn->prepare($item_sql);

            while ($i = $cart_items->fetch_assoc()) {
                $item_stmt->bind_param(
                    "iiid",
                    $order_id,
                    $i['product_id'],
                    $i['quantity'],
                    $i['price']
                );
                $item_stmt->execute();
            }

            // Warenkorb leeren
            $del = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
            $del->bind_param("i", $user_id);
            $del->execute();

            // Erfolgsmeldung anzeigen
            $order_success = true;
        }
    }
}

if (!isset($_SESSION['user_id'])) {
    echo "<p>Bitte einloggen, um den Warenkorb zu sehen.</p>";
    require_once "../includes/footer.php";
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "
    SELECT c.product_id, c.quantity, p.name, p.price, p.image
    FROM cart_items c
    JOIN products p ON c.product_id = p.product_id
    WHERE c.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>

<div class="container">
    <h1>Ihr Warenkorb</h1>

    <!-- ERFOLG- / FEHLERMELDUNG -->
    <?php if (isset($order_success)): ?>
        <div class="order-success" style="padding:15px; background:#d7ffd9; border-left:4px solid #28a745; margin-bottom:20px;">
            Ihre Bestellung wurde erfolgreich übermittelt.<br>
            Sie erhalten in Kürze eine E-Mail mit der Rechnung.
        </div>
    <?php elseif (isset($error)): ?>
        <div class="order-error" style="padding:15px; background:#ffd7d7; border-left:4px solid #d93030; margin-bottom:20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <!-- WARENKORB NUR ANZEIGEN, WENN KEIN ERFOLG -->
    <?php if (!isset($order_success)): ?>

        <?php if ($result->num_rows == 0): ?>
            <p>Ihr Warenkorb ist leer.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Produkt</th>
                    <th>Einzelpreis</th>
                    <th>Menge</th>
                    <th>Gesamt</th>
                    <th>Entfernen</th>
                </tr>

                <?php while ($item = $result->fetch_assoc()): 
                    $sum = $item['price'] * $item['quantity'];
                    $total += $sum;
                    $imagePath = !empty($item['image'])
                        ? "../uploads/product_images/" . $item['image']
                        : "../uploads/product_images/no-image.png";
                ?>
                    <tr>
                        <td class="product-cell">
                            <img src="<?php echo $imagePath; ?>" width="60">
                            <span><?php echo $item['name']; ?></span>
                        </td>
                        <td><?php echo number_format($item['price'], 2); ?> €</td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($sum, 2); ?> €</td>
                        <td>
                            <a class="btn" href="../cart/remove_from_cart.php?product_id=<?php echo $item['product_id']; ?>">X</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>

            <h2>Gesamtsumme: <?php echo number_format($total, 2); ?> €</h2>

            <form method="POST">
                <button type="submit" name="checkout" class="checkout-btn">
                    Bestellung abschließen
                </button>
            </form>

        <?php endif; ?>

    <?php endif; ?>
</div>

<?php require_once "../includes/footer.php"; ?>