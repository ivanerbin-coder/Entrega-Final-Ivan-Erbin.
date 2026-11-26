<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/db.php';

final class OrderRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function createOrder(int $vehicleId, int $buyerId, string $orderType, float $amount): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO orders (vehicle_id, buyer_id, order_type, amount, status)
             VALUES (:vehicle_id, :buyer_id, :order_type, :amount, :status)'
        );
        $stmt->execute([
            'vehicle_id' => $vehicleId,
            'buyer_id' => $buyerId,
            'order_type' => $orderType,
            'amount' => $amount,
            'status' => 'confirmada',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function getOrdersByBuyer(int $buyerId): array
    {
        $stmt = $this->db->prepare(
            'SELECT o.*, v.title, v.brand, v.model, v.year
             FROM orders o
             INNER JOIN vehicles v ON v.id = o.vehicle_id
             WHERE o.buyer_id = :buyer_id
             ORDER BY o.created_at DESC'
        );
        $stmt->execute(['buyer_id' => $buyerId]);
        return $stmt->fetchAll();
    }
}
