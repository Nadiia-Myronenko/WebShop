<?php
require_once "../includes/auth_user.php";
require_once "../includes/db_connect.php";
require_once '../includes/header.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT vorname, nachname, email, strasse, plz, stadt, land, telefon, created_at FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<section class="profile-section">
    <h1>Mein Profil</h1>

    <p><strong>Name:</strong> <?= $user['vorname'] . " " . $user['nachname'] ?></p>
    <p><strong>E-Mail:</strong> <?= $user['email'] ?></p>
    <p><strong>Adresse:</strong> <address><?= $user['strasse'] . ",\n" . $user['plz'] . " " . $user['stadt'] ." (" . $user['land'] .")"?></address></p>
    <p><strong>Konto erstellt:</strong> <?= $user['created_at'] ?></p>
    <p><strong>Tel:</strong> <?= $user['telefon'] ?></p>
</section>
<div class="link-wrapper">
    <a href="../includes/logout.php" class="btn">Logout</a>
</div>
<?php require_once '../includes/footer.php'; ?>