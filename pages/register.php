<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/header.php';

// Wenn Kunde eingeloggt → zum Profil
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Felder empfangen
    $email      = trim($_POST["email"]);
    $password   = $_POST["password"];
    $vorname    = trim($_POST["vorname"]);
    $nachname   = trim($_POST["nachname"]);
    $strasse    = trim($_POST["strasse"]);
    $plz        = trim($_POST["plz"]);
    $stadt      = trim($_POST["stadt"]);
    $telefon    = trim($_POST["telefon"]);

    // Validierung
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Bitte eine gültige E-Mail eingeben.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Passwort muss mindestens 6 Zeichen lang sein.";
    }
    if (!$vorname || !$nachname || !$strasse || !$plz || !$stadt) {
        $errors[] = "Alle Pflichtfelder müssen ausgefüllt werden.";
    }

    // prüfen ob E-Mail existiert
    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $errors[] = "Diese E-Mail wird bereits verwendet.";
    }

    // Wenn keine Fehler → speichern
    if (empty($errors)) {

        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO users (email, password, vorname, nachname, strasse, plz, stadt, land, telefon, role)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Deutschland', ?, 'customer')";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssss",
            $email, $password_hash, $vorname, $nachname, $strasse, $plz, $stadt, $telefon
        );

        if ($stmt->execute()) {
            $success = "Registrierung erfolgreich! Sie können sich jetzt einloggen.";
        } else {
            $errors[] = "Fehler beim Speichern: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrieren</title>
    <link rel="stylesheet" href="/webshop/assets/css/styles.css">
</head>
<body>

<div class="container">
    <h1>Kundenkonto erstellen</h1>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <?php foreach ($errors as $e): ?>
                <p><?= $e ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-box">
            <?= $success ?><br>
        </div>
    <?php else: ?>

    <form method="post">

        <label>E-Mail *</label>
        <input type="email" name="email" required>

        <label>Passwort *</label>
        <input type="password" name="password" required>

        <label>Vorname *</label>
        <input type="text" name="vorname" required>

        <label>Nachname *</label>
        <input type="text" name="nachname" required>

        <label>Straße & Hausnummer *</label>
        <input type="text" name="strasse" required>

        <label>PLZ *</label>
        <input type="text" name="plz" required>

        <label>Stadt *</label>
        <input type="text" name="stadt" required>

        <label>Telefon</label>
        <input type="text" name="telefon">

        <button type="submit">Registrieren</button>
    </form>

    <?php endif; ?>
</div>

</body>
</html>

<?php require_once '../includes/footer.php'; ?>