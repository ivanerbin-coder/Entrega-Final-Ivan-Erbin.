<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../Repositories/OrderRepository.php';
require_once __DIR__ . '/../Repositories/VehicleRepository.php';

final class OrderService
{
    private PDO $db;
    private OrderRepository $orders;
    private VehicleRepository $vehicles;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->orders = new OrderRepository();
        $this->vehicles = new VehicleRepository();
    }

    public function processOrder(int $vehicleId, int $buyerId, string $orderType): int
    {
        if (!in_array($orderType, ['reserva', 'compra'], true)) {
            throw new InvalidArgumentException('Tipo de operación inválido.');
        }

        $this->db->beginTransaction();
        try {
            $vehicle = $this->vehicles->findById($vehicleId);
            if (!$vehicle) {
                throw new RuntimeException('El vehículo no existe.');
            }
            if ((int) $vehicle['user_id'] === $buyerId) {
                throw new RuntimeException('No puedes reservar ni comprar tu propio vehículo.');
            }
            if ($vehicle['status'] !== 'disponible') {
                throw new RuntimeException('Este vehículo ya no está disponible.');
            }

            $amount = $orderType === 'reserva'
                ? round((float) $vehicle['price'] * 0.10, 2)
                : (float) $vehicle['price'];

            $orderId = $this->orders->createOrder($vehicleId, $buyerId, $orderType, $amount);
            $newStatus = $orderType === 'reserva' ? 'reservado' : 'vendido';
            $this->vehicles->updateStatus($vehicleId, $newStatus);

            $this->db->commit();
            return $orderId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function myOrders(int $buyerId): array
    {
        return $this->orders->getOrdersByBuyer($buyerId);
    }
}
