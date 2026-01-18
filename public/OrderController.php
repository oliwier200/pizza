<?php
class OrderController {
    public function submit() {
        // Ustawienie nagłówka na JSON, aby JS wiedział czego się spodziewać
        header('Content-Type: application/json');

        // Odczyt surowych danych JSON z żądania
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        // Sprawdzenie czy JSON jest poprawny
        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode(['error' => 'Nieprawidłowy format danych JSON']);
            return;
        }

        // Walidacja wymaganych pól
        if (empty($data['name']) || empty($data['address']) || empty($data['cart'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Wypełnij wszystkie pola (imię, adres, koszyk)']);
            return;
        }

        // Połączenie z bazą
        $database = new Database();
        $db = $database->getConnection();

        if (!$db) {
            http_response_code(500);
            echo json_encode(['error' => 'Błąd połączenia z bazą danych']);
            return;
        }

        try {
            $order = new Order($db);
            $orderId = $order->create($data['name'], $data['address'], $data['total']);
            $order->addItems($orderId, $data['cart']);

            echo json_encode(['success' => true, 'message' => 'Zamówienie zostało złożone pomyślnie', 'orderId' => $orderId]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Wystąpił błąd podczas składania zamówienia: ' . $e->getMessage()]);
        }
    }
}
?>