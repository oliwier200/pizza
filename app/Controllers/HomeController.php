<?php
class HomeController {
    public function index() {
        $database = new Database();
        $db = $database->getConnection();

        $productModel = new Product($db);
        $products = $productModel->getAll();

        // Załadowanie widoku i przekazanie zmiennej $products
        require '../app/Views/home.php';
    }

    public function cart() {
        require '../app/Views/cart.php';
    }

    public function reservation() {
        require '../app/Views/reservation.php';
    }

    public function contact() {
        require '../app/Views/contact.php';
    }

    public function myOrders() {
        require '../app/Views/my_orders.php';
    }

    public function panel() {
        require '../app/Views/panel.php';
    }
}
?>