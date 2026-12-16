<?php
declare(strict_types=1);

require_once __DIR__ . '/../Models/Flower.php';

final class FlowerController
{
    private Flower $flower;

    public function __construct($db)
    {
        $this->flower = new Flower($db);
    }

    // Get all flowers with search and filters
    public function getFlowers(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));

        $category = isset($_GET['category']) && $_GET['category'] !== ''
            ? trim((string) $_GET['category'])
            : null;

        $lowStockOnly = filter_var(
            $_GET['low_stock'] ?? false,
            FILTER_VALIDATE_BOOLEAN
        );

        $flowers = $this->flower->getAllFlowers(
            $search,
            $category,
            $lowStockOnly
        );

        $this->json([
            'success' => true,
            'data' => ['flowers' => $flowers]
        ]);
    }

    // Get one flower by ID
    public function getFlowerById(int $id): void
    {
        $flower = $this->flower->getFlowerById($id);

        if ($flower === null) {
            $this->json([
                'success' => false,
                'message' => 'Flower not found.'
            ], 404);
            return;
        }

        $this->json([
            'success' => true,
            'data' => ['flower' => $flower]
        ]);
    }

    // Get flowers statistics
    public function getFlowerStats(): void
    {
        $this->json([
            'success' => true,
            'data' => $this->flower->getStats()
        ]);
    }

    // Get available categories
    public function getCategories(): void
    {
        $this->json([
            'success' => true,
            'data' => [
                'categories' => $this->flower->getCategories()
            ]
        ]);
    }

    // Create a new flower
    public function createFlower(): void
    {
        try {
            $data = $this->readRequestData();

            $validated = $this->validateFlowerData($data, false);

            if (isset($validated['errors'])) {
                $this->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validated['errors']
                ], 422);
                return;
            }

            $flowerData = $validated['data'];

            $imagePath = $this->saveUploadedImage();

            if ($imagePath === null) {
                $imagePath = $flowerData['image'] ?? null;
            }

            if ($imagePath === null) {
                $this->json([
                    'success' => false,
                    'message' => 'An image is required.'
                ], 422);
                return;
            }

            unset($flowerData['image']);

            $id = $this->flower->create($flowerData, $imagePath);

            if ($id <= 0) {
                $this->removeImage($imagePath);

                $this->json([
                    'success' => false,
                    'message' => 'Failed to create flower.'
                ], 500);
                return;
            }

            $this->json([
                'success' => true,
                'message' => 'Flower created successfully.',
                'data' => [
                    'flower' => $this->flower->getFlowerById($id)
                ]
            ], 201);

        } catch (Throwable $e) {
            $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Update an existing flower
public function updateFlower(int $id): void
{
    try {
        $data = $this->readRequestData();

        $validated = $this->validateFlowerData($data, true);

        if (isset($validated['errors'])) {
            $this->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validated['errors']
            ], 422);

            return;
        }

        $flowerData = $validated['data'];

        // Save only an actually uploaded image
        $uploadedImagePath = $this->saveUploadedImage();

        // Use the provided image path if no file was uploaded
        $imagePath = $uploadedImagePath;

        if ($imagePath === null) {
            $imagePath = $flowerData['image'] ?? null;
        }

        unset($flowerData['image']);

        $oldImagePath = $this->flower->update(
            $id,
            $flowerData,
            $imagePath
        );

        if ($oldImagePath === null) {

            // Remove the newly uploaded image if update failed
            $this->removeImage($uploadedImagePath);

            $this->json([
                'success' => false,
                'message' => 'Flower not found or update failed.'
            ], 404);

            return;
        }

        /*
         * Delete the old image ONLY if a new file was uploaded.
         * Never delete it when the same existing image path is submitted.
         */

        if (
            $uploadedImagePath !== null &&
            $oldImagePath !== '' &&
            $oldImagePath !== $uploadedImagePath
        ) {
            $this->removeImage($oldImagePath);
        }

        $this->json([
            'success' => true,
            'message' => 'Flower updated successfully.',
            'data' => [
                'flower' => $this->flower->getFlowerById($id)
            ]
        ]);

    } catch (Throwable $e) {

        $this->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);

    }
}
    // Delete a flower
    public function deleteFlower(int $id): void
    {
        $flower = $this->flower->delete($id);

        if ($flower === null) {
            $this->json([
                'success' => false,
                'message' => 'Flower not found or could not be deleted.'
            ], 404);
            return;
        }

        $this->removeImage($flower['image'] ?? null);

        $this->json([
            'success' => true,
            'message' => 'Flower deleted successfully.'
        ]);
    }

    // Read JSON or form data
    private function readRequestData(): array
    {
        $contentType = strtolower(
            (string) ($_SERVER['CONTENT_TYPE'] ?? '')
        );

        if (str_contains($contentType, 'application/json')) {
            $raw = file_get_contents('php://input');

            if ($raw === false || trim($raw) === '') {
                return [];
            }

            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : [];
        }

        return $_POST;
    }

    // Validate flower data
    private function validateFlowerData(
        array $input,
        bool $isUpdate
    ): array {
        $data = [];
        $errors = [];

        if (!$isUpdate) {
            foreach (['name', 'category', 'price', 'stock'] as $field) {
                if (
                    !isset($input[$field]) ||
                    trim((string) $input[$field]) === ''
                ) {
                    $errors[$field] = "$field is required.";
                }
            }
        }

        if (isset($input['name'])) {
            $name = trim((string) $input['name']);

            if ($name === '' || strlen($name) > 150) {
                $errors['name'] = 'Name must not exceed 150 characters.';
            } else {
                $data['name'] = $name;
            }
        }

        if (isset($input['category'])) {
            $category = trim((string) $input['category']);

            if ($category === '' || strlen($category) > 100) {
                $errors['category'] = 'Category must not exceed 100 characters.';
            } else {
                $data['category'] = $category;
            }
        }

        if (isset($input['price'])) {
            if (
                !is_numeric($input['price']) ||
                !is_finite((float) $input['price']) ||
                (float) $input['price'] < 0
            ) {
                $errors['price'] = 'Price must be a valid non-negative number.';
            } else {
                $data['price'] = $input['price'];
            }
        }

        if (isset($input['stock'])) {
            $stock = filter_var(
                $input['stock'],
                FILTER_VALIDATE_INT
            );

            if ($stock === false || $stock < 0) {
                $errors['stock'] = 'Stock must be a non-negative integer.';
            } else {
                $data['stock'] = $stock;
            }
        }

        if (array_key_exists('description', $input)) {
            $data['description'] = trim(
                (string) $input['description']
            );
        }

        if (isset($input['image'])) {
            $image = trim((string) $input['image']);

            if ($image !== '') {
                $isUrl = filter_var(
                    $image,
                    FILTER_VALIDATE_URL
                ) && in_array(
                    strtolower((string) parse_url($image, PHP_URL_SCHEME)),
                    ['http', 'https'],
                    true
                );

                $isLocalPath = !str_contains($image, '..')
                    && preg_match('/^[a-zA-Z0-9_\/.-]+$/', $image);

                if (!$isUrl && !$isLocalPath) {
                    $errors['image'] = 'Invalid image path.';
                } elseif (strlen($image) > 255) {
                    $errors['image'] = 'Image path is too long.';
                } else {
                    $data['image'] = $image;
                }
            }
        }

        if (
            $isUpdate &&
            empty($data) &&
            !$this->hasUploadedImage()
        ) {
            $errors['flower'] = 'At least one field or image is required.';
        }

        return empty($errors)
            ? ['data' => $data]
            : ['errors' => $errors];
    }

    // Check uploaded image
    private function hasUploadedImage(): bool
    {
        return isset($_FILES['image'])
            && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE)
                !== UPLOAD_ERR_NO_FILE;
    }

    // Save uploaded image
    private function saveUploadedImage(): ?string
    {
        if (!$this->hasUploadedImage()) {
            return null;
        }

        $file = $_FILES['image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('Image must not exceed 5 MB.');
        }

        $tmpPath = $file['tmp_name'];

        if (!is_uploaded_file($tmpPath)) {
            throw new RuntimeException('Invalid uploaded image.');
        }

        // Check image MIME type
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpPath);

        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($extensions[$mimeType])) {
            throw new RuntimeException(
                'Only JPG, PNG and WEBP images are allowed.'
            );
        }

        $uploadDirectory = __DIR__ . '/../public/uploads/flowers';

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0775, true) &&
            !is_dir($uploadDirectory)
        ) {
            throw new RuntimeException('Could not create upload directory.');
        }

        $fileName = bin2hex(random_bytes(16))
            . '.' . $extensions[$mimeType];

        $destination = $uploadDirectory . '/' . $fileName;

        if (!move_uploaded_file($tmpPath, $destination)) {
            throw new RuntimeException('Could not save image.');
        }

        return '/uploads/flowers/' . $fileName;
    }

    // Remove uploaded image only
    private function removeImage(?string $imagePath): void
    {
        if (
            !$imagePath ||
            !str_starts_with($imagePath, '/uploads/flowers/')
        ) {
            return;
        }

        $fileName = basename($imagePath);

        $fullPath = __DIR__
            . '/../public/uploads/flowers/'
            . $fileName;

        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }

    // Return JSON response
    private function json(
        array $payload,
        int $statusCode = 200
    ): void {
        http_response_code($statusCode);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }
}
?>