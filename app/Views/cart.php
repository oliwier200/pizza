<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koszyk - Pizzeria Studencka</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="navbar">
    <a href="index.php">Menu</a>
    <a href="cart" class="active">Koszyk</a>
    <a href="reservation">Rezerwacja</a>
    <a href="contact">Kontakt</a>
    <a href="my-orders">Moje Zamówienia</a>
    <a href="panel">Panel</a>
</div>

<div class="main-container">
    <div class="cart-section">
        <h2>Twój Koszyk</h2>
        <div id="cart-list">
            <!-- Tutaj JS wyrenderuje produkty -->
            <p>Koszyk jest pusty lub ładowanie...</p>
        </div>
        <div class="cart-total">
            Razem: <span id="total-price">0.00</span> PLN
        </div>
        <hr>
        <div class="order-form">
            <h3>Dane do dostawy</h3>
            <input type="text" id="customerName" placeholder="Imię i nazwisko">
            <textarea id="customerAddress" placeholder="Adres dostawy"></textarea>
            <button class="btn-order" onclick="submitOrder()">ZAMAWIAM</button>
        </div>
    </div>
</div>

<script src="js/script.js"></script>
</body>
</html>