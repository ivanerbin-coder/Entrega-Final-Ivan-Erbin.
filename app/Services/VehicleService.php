<?php
declare(strict_types=1);

require_once __DIR__ . '/../Repositories/VehicleRepository.php';

final class VehicleService
{
    private const MAX_FILE_BYTES = 5_242_880;
    private const ALLOWED_MIME_EXT = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    private const DEFAULT_IMAGE = 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=900&q=80';

    private VehicleRepository $vehicles;

    public function __construct()
    {
        $this->vehicles = new VehicleRepository();
    }

    public function listVehicles(array $query, int $perPage = 6): array
    {
        $filters = [
            'q' => trim((string) ($query['q'] ?? '')),
            'brand' => trim((string) ($query['brand'] ?? '')),
            'year_min' => !empty($query['year_min']) ? (int) $query['year_min'] : null,
            'year_max' => !empty($query['year_max']) ? (int) $query['year_max'] : null,
            'price_min' => !empty($query['price_min']) ? (float) $query['price_min'] : null,
            'price_max' => !empty($query['price_max']) ? (float) $query['price_max'] : null,
        ];

        $perPage = max(1, min(48, $perPage));
        $totalItems = $this->vehicles->countFiltered($filters);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page = max(1, min($totalPages, (int) ($query['page'] ?? 1)));
        $offset = ($page - 1) * $perPage;

        return [
            'items' => $this->vehicles->searchPaginated($filters, $perPage, $offset),
            'brands' => $this->vehicles->getDistinctBrands(),
            'filters' => $filters,
            'pagination' => [
                'page' => $page,
                'perPage' => $perPage,
                'totalItems' => $totalItems,
                'totalPages' => $totalPages,
            ],
        ];
    }

    public function getVehicle(int $id): array
    {
        $vehicle = $this->vehicles->findById($id);
        if (!$vehicle) {
            throw new RuntimeException('La publicación no existe.');
        }
        return $vehicle;
    }

    public function publishVehicle(int $userId, array $input, ?array $file = null): int
    {
        $clean = $this->validateAndNormalize($input, $file, self::DEFAULT_IMAGE);
        $clean['user_id'] = $userId;
        return $this->vehicles->create($clean);
    }

    public function editVehicle(int $vehicleId, int $userId, array $input, ?array $file = null): void
    {
        $existing = $this->getVehicle($vehicleId);
        if ((int) $existing['user_id'] !== $userId) {
            throw new RuntimeException('No tienes permiso para editar esta publicación.');
        }
        $clean = $this->validateAndNormalize($input, $file, (string) $existing['image_url']);
        $this->vehicles->update($vehicleId, $userId, $clean);
    }

    public function deleteVehicle(int $vehicleId, int $userId): void
    {
        $existing = $this->getVehicle($vehicleId);
        if ((int) $existing['user_id'] !== $userId) {
            throw new RuntimeException('No tienes permiso para eliminar esta publicación.');
        }
        $this->vehicles->delete($vehicleId, $userId);
    }

    private function validateAndNormalize(array $input, ?array $file, string $fallbackImage): array
    {
        $title = trim((string) ($input['title'] ?? ''));
        $brand = trim((string) ($input['brand'] ?? ''));
        $model = trim((string) ($input['model'] ?? ''));
        $year = (int) ($input['year'] ?? 0);
        $price = (float) ($input['price'] ?? 0);
        $mileage = max(0, (int) ($input['mileage'] ?? 0));
        $description = trim((string) ($input['description'] ?? ''));
        $imageUrl = trim((string) ($input['image_url'] ?? ''));

        if ($title === '' || $brand === '' || $model === '') {
            throw new InvalidArgumentException('Título, marca y modelo son obligatorios.');
        }
        $maxYear = (int) date('Y') + 1;
        if ($year < 1950 || $year > $maxYear) {
            throw new InvalidArgumentException("El año debe estar entre 1950 y {$maxYear}.");
        }
        if ($price <= 0) {
            throw new InvalidArgumentException('El precio debe ser mayor a 0.');
        }
        if ($description === '') {
            throw new InvalidArgumentException('Agrega una descripción del vehículo.');
        }

        $finalImage = $fallbackImage;
        if ($imageUrl !== '' && filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            $finalImage = $imageUrl;
        }

        if ($file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $finalImage = $this->storeUploadedImage($file);
        }

        return [
            'title' => $title,
            'brand' => $brand,
            'model' => $model,
            'year' => $year,
            'price' => $price,
            'mileage' => $mileage,
            'description' => $description,
            'image_url' => $finalImage,
        ];
    }

    private function storeUploadedImage(array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Error al subir el archivo de imagen.');
        }
        if (($file['size'] ?? 0) > self::MAX_FILE_BYTES) {
            throw new InvalidArgumentException('La imagen supera el tamaño máximo permitido de 5 MB.');
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new InvalidArgumentException('Archivo subido no válido.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpPath);
        if (!isset(self::ALLOWED_MIME_EXT[$mime])) {
            throw new InvalidArgumentException('Solo se permiten imágenes JPG, PNG o WEBP.');
        }

        $uploadDir = __DIR__ . '/../../public/uploads';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            throw new RuntimeException('No se pudo crear el directorio de imágenes.');
        }

        $filename = 'veh_' . bin2hex(random_bytes(12)) . '.' . self::ALLOWED_MIME_EXT[$mime];
        $destination = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($tmpPath, $destination)) {
            throw new RuntimeException('No se pudo guardar la imagen en el servidor.');
        }

        return 'uploads/' . $filename;
    }
}
