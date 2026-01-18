<?php
class Order {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($name, $address, $total, $details) {
        // Zwraca ID nowo utworzonego zamówienia
        $query = "INSERT INTO orders (customer_name, customer_address, total_price, order_details) VALUES (:name, :address, :total, :details) RETURNING id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':name' => $name,
            ':address' => $address,
            ':total' => $total,
            ':details' => $details
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['id'];
    }

    public function addItems($orderId, $cartItems) {
        $query = "INSERT INTO order_items (order_id, product_id, quantity, price_at_time) VALUES (:oid, :pid, 1, :price)";
        $stmt = $this->conn->prepare($query);

        foreach ($cartItems as $item) {
            $stmt->execute([
                ':oid' => $orderId,
                ':pid' => $item['id'],
                ':price' => $item['price']
            ]);
        }
    }

    public function getAll() {
        $query = "SELECT * FROM orders ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        // Najpierw usuwamy elementy zamówienia (klucz obcy)
        $queryItems = "DELETE FROM order_items WHERE order_id = :id";
        $stmtItems = $this->conn->prepare($queryItems);
        $stmtItems->execute([':id' => $id]);

        // Następnie usuwamy samo zamówienie
        $queryOrder = "DELETE FROM orders WHERE id = :id";
        $stmtOrder = $this->conn->prepare($queryOrder);
        $stmtOrder->execute([':id' => $id]);
    }
}
?>