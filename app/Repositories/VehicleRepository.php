<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/db.php';

final class VehicleRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    private function buildFilterSql(array $filters, array &$params): string
    {
        $sql = ' FROM vehicles v INNER JOIN users u ON u.id = v.user_id WHERE 1=1';

        if (!empty($filters['q'])) {
            $sql .= ' AND (v.title LIKE :q OR v.brand LIKE :q OR v.model LIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['brand'])) {
            $sql .= ' AND v.brand = :brand';
            $params['brand'] = $filters['brand'];
        }
        if (!empty($filters['year_min'])) {
            $sql .= ' AND v.year >= :year_min';
            $params['year_min'] = (int) $filters['year_min'];
        }
        if (!empty($filters['year_max'])) {
            $sql .= ' AND v.year <= :year_max';
            $params['year_max'] = (int) $filters['year_max'];
        }
        if (!empty($filters['price_min'])) {
            $sql .= ' AND v.price >= :price_min';
            $params['price_min'] = (float) $filters['price_min'];
        }
        if (!empty($filters['price_max'])) {
            $sql .= ' AND v.price <= :price_max';
            $params['price_max'] = (float) $filters['price_max'];
        }

        return $sql;
    }

    public function countFiltered(array $filters): int
    {
        $params = [];
        $sql = 'SELECT COUNT(*)' . $this->buildFilterSql($filters, $params);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function searchPaginated(array $filters, int $limit, int $offset): array
    {
        $params = [];
        $sql = 'SELECT v.*, u.name AS seller_name'
            . $this->buildFilterSql($filters, $params)
            . ' ORDER BY v.created_at DESC LIMIT :limit OFFSET :offset';

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue(':' . $key, $val);
        }
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDistinctBrands(): array
    {
        $stmt = $this->db->query('SELECT DISTINCT brand FROM vehicles ORDER BY brand ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT v.*, u.name AS seller_name, u.email AS seller_email
             FROM vehicles v
             INNER JOIN users u ON u.id = v.user_id
             WHERE v.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO vehicles (user_id, title, brand, model, year, price, mileage, image_url, description, status)
             VALUES (:user_id, :title, :brand, :model, :year, :price, :mileage, :image_url, :description, :status)'
        );
        $stmt->execute([
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'brand' => $data['brand'],
            'model' => $data['model'],
            'year' => $data['year'],
            'price' => $data['price'],
            'mileage' => $data['mileage'],
            'image_url' => $data['image_url'],
            'description' => $data['description'],
            'status' => 'disponible',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE vehicles
             SET title = :title, brand = :brand, model = :model, year = :year,
                 price = :price, mileage = :mileage, image_url = :image_url, description = :description
             WHERE id = :id AND user_id = :user_id'
        );
        return $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
            'title' => $data['title'],
            'brand' => $data['brand'],
            'model' => $data['model'],
            'year' => $data['year'],
            'price' => $data['price'],
            'mileage' => $data['mileage'],
            'image_url' => $data['image_url'],
            'description' => $data['description'],
        ]);
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM vehicles WHERE id = :id AND user_id = :user_id');
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE vehicles SET status = :status WHERE id = :id');
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }
}
