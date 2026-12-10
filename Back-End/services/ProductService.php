<?php
declare(strict_types=1);

final class ProductService
{
    // Products with stock less than or equal to this value are considered low stock.
    public const LOW_STOCK_THRESHOLD = 4;

    public function __construct(private PDO $db)
    {
    }



    private function baseSelect(): string
    {
        return 'SELECT
                    p.id,
                    p.name,
                    p.category_id,
                    c.name AS category,
                    p.price,
                    p.stock,
                    p.description,
                    p.image,
                    p.created_at,
                    p.updated_at
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id';
    }
}