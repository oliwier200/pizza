<?php
// Włączanie błędów (pomocne przy tworzeniu)
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start(); // Uruchomienie sesji dla logowania admina

// Dołączanie plików
require_once '../app/Config/Database.php';
require_once '../app/Models/Product.php';
require_once '../app/Models/Order.php';
require_once '../app/Models/Reservation.php';
require_once '../app/Controllers/HomeController.php';
require_once '../app/Controllers/OrderController.php';
require_once '../app/Controllers/ReservationController.php';
require_once '../app/Controllers/AdminController.php';

// Prosty Routing
$uri = $_SERVER['REQUEST_URI'];

// Czyszczenie ścieżki (działa zarówno na localhost/PizzeriaProject jak i na czystej domenie)
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$scriptName = str_replace('\\', '/', $scriptName); // Fix dla Windows

if (strpos($uri, $scriptName) === 0) {
    $uri = substr($uri, strlen($scriptName));
}
$uri = strtok($uri, '?');
$uri = trim($uri, '/');

// Router
if ($uri == '' || $uri == 'index.php') {
    $controller = new HomeController();
    $controller->index();
} 
elseif ($uri == 'order/submit') {
    $controller = new OrderController();
    $controller->submit();
} 
elseif ($uri == 'cart') {
    $controller = new HomeController();
    $controller->cart();
}
elseif ($uri == 'reservation') {
    $controller = new HomeController();
    $controller->reservation();
}
elseif ($uri == 'contact') {
    $controller = new HomeController();
    $controller->contact();
}
elseif ($uri == 'my-orders') {
    $controller = new HomeController();
    $controller->myOrders();
}
elseif ($uri == 'panel') {
    $controller = new HomeController();
    $controller->panel();
}
elseif ($uri == 'reservation/submit') {
    $controller = new ReservationController();
    $controller->submit();
}
elseif ($uri == 'admin/login') {
    $controller = new AdminController();
    $controller->login();
}
elseif ($uri == 'admin/orders') {
    $controller = new AdminController();
    $controller->getOrders();
}
elseif ($uri == 'admin/delete') {
    $controller = new AdminController();
    $controller->deleteOrder();
}
elseif ($uri == 'admin/reservations') {
    $controller = new AdminController();
    $controller->getReservations();
}
else {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['error' => '404 Not Found']);
}
?>