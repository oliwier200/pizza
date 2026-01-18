<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezerwacja - Pizzeria Studencka</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="navbar">
    <a href="index.php">Menu</a>
    <a href="cart">Koszyk</a>
    <a href="reservation" class="active">Rezerwacja</a>
    <a href="contact">Kontakt</a>
    <a href="my-orders">Moje Zamówienia</a>
    <a href="panel">Panel</a>
</div>

<div class="main-container">
    <div class="page-content">
        <h1>Zarezerwuj stolik</h1>
        <div class="reservation-form">
            <label for="resDate">Data rezerwacji:</label>
            <input type="date" id="resDate">

            <label for="resTime">Godzina (14:00 - 20:00):</label>
            <input type="time" id="resTime" min="14:00" max="20:00">

            <label for="resPeople">Liczba osób:</label>
            <select id="resPeople">
                <option value="2">2 osoby</option>
                <option value="3">3 osoby</option>
                <option value="5">4-5 osób</option>
            </select>

            <button class="btn-order" style="margin-top: 20px;" onclick="submitReservation()">Zarezerwuj</button>
        </div>
    </div>
</div>

<script src="js/script.js"></script>
</body>
</html>