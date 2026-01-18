<?php
class OrderController {
    public function submit() {
        header('Content-Type: application/json');
        
        // Pobranie danych JSON wysłanych przez JavaScript
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            echo json_encode(['success' => false, 'message' => 'Brak danych']);
            return;
        }

        $database = new Database();
        $db = $database->getConnection();
        $orderModel = new Order($db);

        try {
            // Rozpoczęcie transakcji (wszystko albo nic)
            $db->beginTransaction();

            // Obliczenie sumy po stronie serwera (bezpieczeństwo)
            $total = 0;
            $detailsParts = [];
            foreach ($input['cart'] as $item) {
                $total += $item['price'];
                $detailsParts[] = $item['name'];
            }
            $details = implode(", ", $detailsParts);

            // 1. Zapis zamówienia
            $orderId = $orderModel->create($input['customer']['name'], $input['customer']['address'], $total, $details);

            // 2. Zapis szczegółów zamówienia
            $orderModel->addItems($orderId, $input['cart']);

            $db->commit();
            echo json_encode(['success' => true, 'order_id' => $orderId]);

        } catch (Exception $e) {
            $db->rollBack();
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
?>