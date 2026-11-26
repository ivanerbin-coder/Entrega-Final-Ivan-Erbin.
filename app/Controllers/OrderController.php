<?php
declare(strict_types=1);

require_once __DIR__ . '/../Services/OrderService.php';
require_once __DIR__ . '/../Services/AuthService.php';

final class OrderController
{
    private OrderService $orders;
    private AuthService $auth;

    public function __construct()
    {
        $this->orders = new OrderService();
        $this->auth = new AuthService();
    }

    public function handleOrder(array $post): ?string
    {
        $buyerId = $this->auth->requireLogin();
        $vehicleId = (int) ($post['vehicle_id'] ?? 0);
        $orderType = (string) ($post['order_type'] ?? 'reserva');

        try {
            $orderId = $this->orders->processOrder($vehicleId, $buyerId, $orderType);
            header("Location: vehicle.php?id={$vehicleId}&order_id={$orderId}");
            exit;
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }
}
