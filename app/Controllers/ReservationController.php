<?php
class ReservationController {
    public function submit() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            echo json_encode(['success' => false, 'message' => 'Brak danych']);
            return;
        }

        $database = new Database();
        $db = $database->getConnection();
        $reservationModel = new Reservation($db);

        try {
            $result = $reservationModel->create($input['date'], $input['time'], $input['people']);
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Błąd zapisu do bazy']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
?>