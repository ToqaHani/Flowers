<?php

class Flower
{
    private $conn;

    private const LOW_STOCK_THRESHOLD = 4;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get all flowers with search and filters
    public function getAllFlowers(
        string $search = '',
        ?string $category = null,
        bool $lowStockOnly = false
    ): array {

        $conditions = [];
        $params = [];
        $types = '';

        if ($search !== '') {
            $conditions[] = '(name LIKE ? OR category LIKE ?)';

            $keyword = '%' . $search . '%';

            $params[] = $keyword;
            $params[] = $keyword;

            $types .= 'ss';
        }

        if ($category !== null) {
            $conditions[] = 'category = ?';

            $params[] = $category;
            $types .= 's';
        }

        if ($lowStockOnly) {
            $conditions[] = 'stock <= ?';

            $params[] = self::LOW_STOCK_THRESHOLD;
            $types .= 'i';
        }

        $sql = "SELECT *
                FROM flowers";

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $sql .= " ORDER BY flower_id ASC";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return [];
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            $stmt->close();
            return [];
        }

        $result = $stmt->get_result();

        $flowers = $result
            ? $result->fetch_all(MYSQLI_ASSOC)
            : [];

        $stmt->close();

        return $flowers;
    }


    // Get flower by ID
    public function getFlowerById(int $flowerId): ?array
    {
        if ($flowerId <= 0) {
            return null;
        }

        $sql = "SELECT *
                FROM flowers
                WHERE flower_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $flowerId);

        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }

        $result = $stmt->get_result();

        $flower = $result
            ? $result->fetch_assoc()
            : null;

        $stmt->close();

        return $flower ?: null;
    }


    // Get flowers statistics
    public function getStats(): array
    {
        $totalFlowers = 0;
        $totalCategories = 0;
        $lowStockFlowers = 0;

        // Total flowers
        $result = $this->conn->query(
            "SELECT COUNT(*) AS total
             FROM flowers"
        );

        if ($result) {
            $totalFlowers = (int) $result->fetch_assoc()['total'];
            $result->free();
        }

        // Total categories
        $result = $this->conn->query(
            "SELECT COUNT(DISTINCT category) AS total
             FROM flowers"
        );

        if ($result) {
            $totalCategories = (int) $result->fetch_assoc()['total'];
            $result->free();
        }

        // Low stock flowers
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total
             FROM flowers
             WHERE stock <= ?"
        );

        if ($stmt) {
            $threshold = self::LOW_STOCK_THRESHOLD;

            $stmt->bind_param("i", $threshold);

            if ($stmt->execute()) {
                $result = $stmt->get_result();

                if ($result) {
                    $lowStockFlowers = (int) $result
                        ->fetch_assoc()['total'];
                }
            }

            $stmt->close();
        }

        return [
            'total_flowers' => $totalFlowers,
            'total_categories' => $totalCategories,
            'low_stock' => $lowStockFlowers,
            'low_stock_threshold' => self::LOW_STOCK_THRESHOLD
        ];
    }


    // Get all categories
    public function getCategories(): array
    {
        $sql = "SELECT DISTINCT category
                FROM flowers
                ORDER BY category ASC";

        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        $categories = $result->fetch_all(MYSQLI_ASSOC);

        $result->free();

        return $categories;
    }


    // Create a new flower
    public function create(array $data, string $imagePath): int
    {
        $sql = "INSERT INTO flowers
                    (name, category, price, stock, description, image)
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

        $stmt->bind_param(
            "ssdiss",
            $name,
            $category,
            $price,
            $stock,
            $description,
            $imagePath
        );

        if (!$stmt->execute()) {
            $stmt->close();
            return 0;
        }

        $flowerId = $this->conn->insert_id;

        $stmt->close();

        return $flowerId;
    }


    // Update an existing flower
    public function update(
        int $flowerId,
        array $data,
        ?string $newImagePath = null
    ): ?string {

        if ($flowerId <= 0) {
            return null;
        }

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
        $params = [];
        $types = '';

        foreach ($allowedFields as $field) {

            if (array_key_exists($field, $data)) {

                $sets[] = "$field = ?";

                $params[] = $data[$field];

                $types .= match ($field) {
                    'price' => 'd',
                    'stock' => 'i',
                    default => 's'
                };
            }
        }

        if ($newImagePath !== null) {
            $sets[] = "image = ?";

            $params[] = $newImagePath;

            $types .= 's';
        }

        if (empty($sets)) {
            return '';
        }

        $sql = "UPDATE flowers
                SET " . implode(', ', $sets) . "
                WHERE flower_id = ?";

        $params[] = $flowerId;
        $types .= 'i';

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param($types, ...$params);

        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }

        $stmt->close();

        // Return old image path if a new image was uploaded
        return $newImagePath !== null
            ? $current['image']
            : '';
    }


    // Delete a flower
    public function delete(int $flowerId): ?array
    {
        if ($flowerId <= 0) {
            return null;
        }

        $flower = $this->getFlowerById($flowerId);

        if ($flower === null) {
            return null;
        }

        $sql = "DELETE FROM flowers
                WHERE flower_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $flowerId);

        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }

        if ($stmt->affected_rows !== 1) {
            $stmt->close();
            return null;
        }

        $stmt->close();

        return $flower;
    }
}

?>