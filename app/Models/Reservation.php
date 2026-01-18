<?php
class Reservation {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($date, $time, $people) {
        $query = "INSERT INTO reservations (reservation_date, reservation_time, people) VALUES (:date, :time, :people)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':date' => $date,
            ':time' => $time,
            ':people' => $people
        ]);
    }

    public function getAll() {
        $query = "SELECT * FROM reservations ORDER BY reservation_date DESC, reservation_time DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>