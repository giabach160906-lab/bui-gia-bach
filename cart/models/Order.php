<?php
require_once __DIR__ . '/../core/Database.php';

class Order
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(string $customerName, float $total): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO orders (customer_name, total_amount) VALUES (:name, :total)'
        );
        $stmt->execute(['name' => $customerName, 'total' => $total]);
        return (int) $this->db->lastInsertId();
    }
}
