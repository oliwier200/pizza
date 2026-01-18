<?php
// Ten plik obsługuje zamówienie bezpośrednio, pomijając główny Router

// 1. Wczytujemy konfigurację i modele (wychodzimy 2 foldery w górę: ../../)
require_once '../../app/Config/Database.php';
require_once '../../app/Models/Product.php';
require_once '../../app/Models/Order.php';
require_once '../../app/Controllers/OrderController.php';

// 2. Uruchamiamy kontroler
$controller = new OrderController();
$controller->submit();
?>