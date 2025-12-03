

<!DOCTYPE html>
<html>
<head>
    <title>ZYX</title>
    <link rel="stylesheet" href="/webshop/assets/css/styles.css">
</head>
<body>
    <div class="page-container"> <!-- GANZER SEITENCONTAINER -->
        <header>
            <div class="logo-slogan-container">
                <a class="logo" href="/webshop/index.php"><img src="/webshop/assets/images/logo.png" alt="ZYX" width=200 class= "logo-img"></a>
                <strong class="slogan">Webhosting ohne Sorgen!</strong>
            </div> 
            <nav class="navbar">
                <div class="navbar-left">
                    <a href="/webshop/index.php">Startseite</a>
                    <a href="/webshop/pages/products.php">Produkte</a>
                    <a href="/webshop/pages/categories.php">Kategorien</a>
                    <a class = "search-link" href="/webshop/pages/search.php">Suche <svg class= "search-icon" width="12" height="12" fill="#fff" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"/></svg></a>
                </div>
                <div class="navbar-right">
                    <a href="/webshop/pages/cart.php" class="cart-link">
                        <svg class= "cart-icon" xmlns='http://www.w3.org/2000/svg' width="24" height= "24" fill='none' viewBox='0.63 0 22.74 24'>
                            <path  fill-rule='evenodd'
                                d='M16.947 5.947V6h1v-.053a5.947 5.947 0 0 0-11.894 0V6h1v-.053a4.947 4.947 0 0 1 9.894 0ZM2.863 9.877A1 1 0 0 1 3.856 9h16.289a1 1 0 0 1 .992.877l1.209 9.754A3 3 0 0 1 19.368 23H4.632a3 3 0 0 1-2.977-3.369l1.208-9.754Zm-.992-.123A2 2 0 0 1 3.856 8h16.289a2 2 0 0 1 1.985 1.754l1.208 9.754A4 4 0 0 1 19.368 24H4.632a4 4 0 0 1-3.97-4.492l1.209-9.754Z'
                                clip-rule='evenodd' />
                        </svg></a>
                    <a href="/webshop/pages/profile.php" class="profile-link">
                        <svg class="profile-icon" xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' width="24" height= "24">
                            <path  fill-rule='evenodd'
                                d='M12 10a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 14h12c0-6.627-5.373-12-12-12S0 17.373 0 24h12Z'
                                clip-rule='evenodd' />
                        </svg></a>
                    <div class="navbar-login-register">
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/webshop/includes/logout.php" class="login-link">Logout</a>
    <?php else: ?>
        <a href="/webshop/includes/login.php" class="login-link">Login</a>
        <a href="/webshop/pages/register.php" class="register-link">Registrieren</a>
    <?php endif; ?>
</div>
                </div>
            </nav>
        </header>
        <main class="main-container">
