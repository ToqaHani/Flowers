<?php

class Flower {
    private $conn;
    private const LOW_STOCK_THRESHOLD = 4;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllFlowers(
        string $search = '',
        ?string $category = null,
        bool $lowStockOnly = false
    ): array {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $conditions[] = '(name LIKE ? OR category LIKE ?)';
            $keyword = '%' . $search . '%';
            $params[] = $keyword;
            $params[] = $keyword;
        }

        if ($category !== null) {
            $conditions[] = 'category = ?';
            $params[] = $category;
        }

        if ($lowStockOnly) {
            $conditions[] = 'stock <= ?';
            $params[] = self::LOW_STOCK_THRESHOLD;
        }

        $sql = "SELECT * FROM flowers";

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY flower_id ASC';

        $stmt = $this->conn->prepare($sql);

        if (!$stmt || !$stmt->execute($params)) {
            return [];
        }

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getFlowerById(int $flowerId): ?array {
        $sql = "SELECT * FROM flowers WHERE flower_id = ?";
        $stmt = $this->conn->prepare($sql);

        if (!$stmt || !$stmt->execute([$flowerId])) {
            return null;
        }

        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function getStats(): array {
        $totalFlowers = 0;
        $totalCategories = 0;
        $lowStockFlowers = 0;

        $result = $this->conn->query(
            "SELECT COUNT(*) AS total FROM flowers"
        );

        if ($result) {
            $totalFlowers = (int) $result->fetch_assoc()['total'];
        }

        $result = $this->conn->query(
            "SELECT COUNT(DISTINCT category) AS total FROM flowers"
        );

        if ($result) {
            $totalCategories = (int) $result->fetch_assoc()['total'];
        }

        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM flowers WHERE stock <= ?"
        );

        if ($stmt && $stmt->execute([self::LOW_STOCK_THRESHOLD])) {
            $lowStockFlowers = (int) $stmt->get_result()->fetch_assoc()['total'];
        }

        return [
            'total_flowers' => $totalFlowers,
            'total_categories' => $totalCategories,
            'low_stock' => $lowStockFlowers,
            'low_stock_threshold' => self::LOW_STOCK_THRESHOLD,
        ];
    }

    public function getCategories(): array {
        $sql = "SELECT DISTINCT category FROM flowers ORDER BY category ASC";
        $result = $this->conn->query($sql);

        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function create(array $data, ?string $imagePath): int {
        $sql = "INSERT INTO flowers (name, category, price, stock, description, image)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return 0;
        }

        $name = $data['name'];
        $category = $data['category'];
        $price = $data['price'];
        $stock = $data['stock'];
        $description = $data['description'] ?? '';

        if (!$stmt->execute([
            $name,
            $category,
            $price,
            $stock,
            $description,
            $imagePath
        ])) {
            return 0;
        }

        return $this->conn->insert_id;
    }

    public function update(
        int $flowerId,
        array $data,
        ?string $newImagePath = null
    ): ?string {
        $current = $this->getFlowerById($flowerId);

        if ($current === null) {
            return null;
        }

        $allowedFields = [
            'name',
            'category',
            'price',
            'stock',
            'description'
        ];

        $sets = [];
        $values = [];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $sets[] = "$field = ?";
                $values[] = $data[$field];
            }
        }

        if ($newImagePath !== null) {
            $sets[] = 'image = ?';
            $values[] = $newImagePath;
        }

        if ($sets === []) {
            return '';
        }

        $sql = "UPDATE flowers SET " . implode(', ', $sets) . " WHERE flower_id = ?";
        $values[] = $flowerId;

        $stmt = $this->conn->prepare($sql);

        if (!$stmt || !$stmt->execute($values)) {
            return null;
        }

        return $newImagePath !== null ? $current['image'] : '';
    }

    public function delete(int $flowerId): ?array {
        $flower = $this->getFlowerById($flowerId);

        if ($flower === null) {
            return null;
        }

        $stmt = $this->conn->prepare(
            "DELETE FROM flowers WHERE flower_id = ?"
        );

        if (!$stmt || !$stmt->execute([$flowerId])) {
            return null;
        }

        return $flower;
    }
}

?>