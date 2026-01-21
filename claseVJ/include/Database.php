<?php

class Database {
    
    private $host = 'localhost';
    private $db_name = 'clasevj';
    private $username = 'batman';
    private $password = '2000';
    private $conn = null;

    /**
     *  Get database connection
     *  @return PDO/null
     */
    public function getConnection() {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            // Set PDO error mode to exception
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Set default fetch mode to associative array
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            return $this->conn;

        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
            return null;
        }
    }

    /**
     *  Close the database connection
     */
    public function closeConnection() {
        $this->conn = null;
    }
}

?>