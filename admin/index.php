<?php
session_start();
if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="/webshop/assets/css/styles.css">
</head>
<body>

<div class="container">
    <h1>Admin Login</h1>

    <form action="login.php" method="post">
        <label>Benutzername:</label>
        <input type="text" name="username" required>

        <label>Passwort:</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Login</button>
    </form>
</div>

</body>
</html>