<?php
declare(strict_types=1);

require_once __DIR__ . '/../Services/VehicleService.php';
require_once __DIR__ . '/../Services/AuthService.php';

final class VehicleController
{
    private VehicleService $vehicles;
    private AuthService $auth;

    public function __construct()
    {
        $this->vehicles = new VehicleService();
        $this->auth = new AuthService();
    }

    public function catalog(array $query): array
    {
        return $this->vehicles->listVehicles($query, 6);
    }

    public function detail(int $id): array
    {
        return $this->vehicles->getVehicle($id);
    }

    public function handlePublish(array $post, array $files = []): ?string
    {
        $userId = $this->auth->requireLogin();
        try {
            $id = $this->vehicles->publishVehicle($userId, $post, $files['image_file'] ?? null);
            header("Location: vehicle.php?id={$id}&created=1");
            exit;
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }

    public function handleEdit(int $id, array $post, array $files = []): ?string
    {
        $userId = $this->auth->requireLogin();
        try {
            $this->vehicles->editVehicle($id, $userId, $post, $files['image_file'] ?? null);
            header("Location: vehicle.php?id={$id}&updated=1");
            exit;
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }

    public function handleDelete(int $id): ?string
    {
        $userId = $this->auth->requireLogin();
        try {
            $this->vehicles->deleteVehicle($id, $userId);
            header('Location: index.php?deleted=1');
            exit;
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }
}
