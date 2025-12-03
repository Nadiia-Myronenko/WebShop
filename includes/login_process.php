<?php
session_start();
require_once "db_connect.php";

$login    = trim($_POST['login']);     // kann E-Mail ODER Username sein
$password = $_POST['password'];

// Benutzer anhand von E-Mail ODER Username suchen
$sql = "SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $login, $login);
$stmt->execute();
$result = $stmt->get_result();

// Benutzer existiert?
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Passwort prüfen
    if (password_verify($password, $user['password'])) {

        // ADMIN → Dashboard
        if ($user['role'] === "admin") {
            $_SESSION['admin'] = $user['user_id'];
            header("Location: /webshop/admin/dashboard.php");
            exit;
        }

        // KUNDE → Profil
        $_SESSION['user_id'] = $user['user_id'];
        header("Location: /webshop/pages/profile.php");
        exit;
    }
}

// Login fehlgeschlagen
header("Location: login.php?error=1");
exit;