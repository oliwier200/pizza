<?php
class Database {
    // USTAWIENIA BAZY DANYCH
    private $host = "localhost";
    private $db_name = "pizzeria_db";
    private $username = "postgres";   // użytkownik 
    private $password = "admin";       // haslo
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $dsn = "pgsql:host=" . $this->host . ";dbname=" . $this->db_name;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Błąd połączenia z bazą: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>