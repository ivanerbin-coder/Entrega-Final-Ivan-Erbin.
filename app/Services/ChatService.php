<?php
declare(strict_types=1);

require_once __DIR__ . '/../Repositories/MessageRepository.php';
require_once __DIR__ . '/../Repositories/VehicleRepository.php';

final class ChatService
{
    private MessageRepository $messages;
    private VehicleRepository $vehicles;

    public function __construct()
    {
        $this->messages = new MessageRepository();
        $this->vehicles = new VehicleRepository();
    }

    public function sendMessage(int $vehicleId, int $senderId, int $receiverId, string $body): int
    {
        $body = trim($body);
        if ($body === '') {
            throw new InvalidArgumentException('El mensaje no puede estar vacío.');
        }
        if ($senderId === $receiverId) {
            throw new InvalidArgumentException('No puedes enviarte un mensaje a ti mismo.');
        }
        $vehicle = $this->vehicles->findById($vehicleId);
        if (!$vehicle) {
            throw new RuntimeException('Vehículo no encontrado.');
        }

        return $this->messages->create($vehicleId, $senderId, $receiverId, $body);
    }

    public function getThread(int $vehicleId, int $currentUserId, int $otherUserId): array
    {
        return $this->messages->getConversation($vehicleId, $currentUserId, $otherUserId);
    }

    public function getInbox(int $userId): array
    {
        return $this->messages->getUserThreads($userId);
    }
}
