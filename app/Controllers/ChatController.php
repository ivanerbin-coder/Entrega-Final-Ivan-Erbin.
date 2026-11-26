<?php
declare(strict_types=1);

require_once __DIR__ . '/../Services/ChatService.php';
require_once __DIR__ . '/../Services/VehicleService.php';
require_once __DIR__ . '/../Services/AuthService.php';

final class ChatController
{
    private ChatService $chat;
    private VehicleService $vehicles;
    private AuthService $auth;

    public function __construct()
    {
        $this->chat = new ChatService();
        $this->vehicles = new VehicleService();
        $this->auth = new AuthService();
    }

    public function handleSend(array $post): ?string
    {
        $senderId = $this->auth->requireLogin();
        $vehicleId = (int) ($post['vehicle_id'] ?? 0);
        $receiverId = (int) ($post['receiver_id'] ?? 0);
        $body = (string) ($post['body'] ?? '');

        try {
            $this->chat->sendMessage($vehicleId, $senderId, $receiverId, $body);
            header("Location: chat.php?vehicle_id={$vehicleId}&other_id={$receiverId}");
            exit;
        } catch (Throwable $e) {
            return $e->getMessage();
        }
    }

    public function workspace(int $currentUserId, int $vehicleId, int $otherUserId): array
    {
        $threads = $this->chat->getInbox($currentUserId);
        $vehicle = $vehicleId > 0 ? $this->vehicles->getVehicle($vehicleId) : null;
        $messages = ($vehicleId > 0 && $otherUserId > 0)
            ? $this->chat->getThread($vehicleId, $currentUserId, $otherUserId)
            : [];

        return compact('threads', 'vehicle', 'messages');
    }
}
