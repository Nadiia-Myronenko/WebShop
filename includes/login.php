<?php
session_start();
require_once 'header.php';
?>



<div class="container">
    <h1>Login</h1>

    <?php if (isset($_GET['error'])): ?>
        <p style="color: red;">Falsche Zugangsdaten!</p>
    <?php endif; ?>

    <form action="login_process.php" method="POST">

        <label>E-Mail oder Benutzername</label>
        <input type="text" name="login" required>

        <label>Passwort</label>
        <input type="password" name="password" required>

        <button type="submit">Einloggen</button>
    </form>

</div>

<?php require_once 'footer.php'; ?>
