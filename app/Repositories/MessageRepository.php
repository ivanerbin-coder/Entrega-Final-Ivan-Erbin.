<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/db.php';

final class MessageRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getConversation(int $vehicleId, int $userA, int $userB): array
    {
        $stmt = $this->db->prepare(
            'SELECT m.*, s.name AS sender_name, r.name AS receiver_name
             FROM messages m
             INNER JOIN users s ON s.id = m.sender_id
             INNER JOIN users r ON r.id = m.receiver_id
             WHERE m.vehicle_id = :vehicle_id
               AND ((m.sender_id = :a1 AND m.receiver_id = :b1) OR (m.sender_id = :b2 AND m.receiver_id = :a2))
             ORDER BY m.created_at ASC, m.id ASC'
        );
        $stmt->execute([
            'vehicle_id' => $vehicleId,
            'a1' => $userA,
            'b1' => $userB,
            'b2' => $userB,
            'a2' => $userA,
        ]);
        return $stmt->fetchAll();
    }

    public function getUserThreads(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT DISTINCT
                m.vehicle_id,
                v.title AS vehicle_title,
                CASE WHEN m.sender_id = :uid1 THEN m.receiver_id ELSE m.sender_id END AS other_user_id,
                u.name AS other_user_name
             FROM messages m
             INNER JOIN vehicles v ON v.id = m.vehicle_id
             INNER JOIN users u ON u.id = CASE WHEN m.sender_id = :uid2 THEN m.receiver_id ELSE m.sender_id END
             WHERE m.sender_id = :uid3 OR m.receiver_id = :uid4'
        );
        $stmt->execute([
            'uid1' => $userId,
            'uid2' => $userId,
            'uid3' => $userId,
            'uid4' => $userId,
        ]);
        return $stmt->fetchAll();
    }

    public function create(int $vehicleId, int $senderId, int $receiverId, string $body): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO messages (vehicle_id, sender_id, receiver_id, body)
             VALUES (:vehicle_id, :sender_id, :receiver_id, :body)'
        );
        $stmt->execute([
            'vehicle_id' => $vehicleId,
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'body' => $body,
        ]);
        return (int) $this->db->lastInsertId();
    }
}
