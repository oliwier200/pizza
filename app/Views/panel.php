<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admina - Pizzeria Studencka</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="navbar">
    <a href="index.php">Menu</a>
    <a href="cart">Koszyk</a>
    <a href="reservation">Rezerwacja</a>
    <a href="contact">Kontakt</a>
    <a href="my-orders">Moje Zamówienia</a>
    <a href="panel" class="active">Panel</a>
</div>

<div class="main-container">
    <div id="admin-content" class="page-content">
        <h1>Panel Administratora</h1>
        
        <div id="login-form" class="login-box" style="display: none;">
            <h3>Zaloguj się</h3>
            <input type="text" id="adminUser" placeholder="Login" style="width: 100%; padding: 10px; margin-bottom: 10px;">
            <input type="password" id="adminPass" placeholder="Hasło" style="width: 100%; padding: 10px; margin-bottom: 10px;">
            <button onclick="adminLogin()" class="btn-order">Zaloguj</button>
        </div>

        <div id="admin-data" style="display: none;">
            <div style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <h2>Wszystkie Zamówienia</h2>
                    <div id="orders-list"></div>
                </div>
                <div style="flex: 1;">
                    <h2>Wszystkie Rezerwacje</h2>
                    <div id="reservations-list"></div>
                </div>
            </div>
            <button onclick="location.reload()" style="margin-top: 20px; padding: 10px;">Odśwież</button>
        </div>

    </div>
</div>

<script src="js/script.js"></script>
</body>
</html>