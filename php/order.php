<?php
class Order {
    private static $instance = null;
    private $conn;

    private function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "register_login");

        if ($this->conn->connect_error) {
            die("Connexion échouée: " . $this->conn->connect_error);
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Order();
        }
        return self::$instance;
    }

    public function saveOrder($user_id, $name, $price) {
        $stmt = $this->conn->prepare("INSERT INTO orders (user_id, product_name, quantity, price) VALUES (?, ?, ?, ?)");
        $qty = 1; // default quantity for now
        $stmt->bind_param("isid", $user_id, $name, $qty, $price);
        $stmt->execute();
        $stmt->close();
    }
}
?>