<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/DTO.php';

use SwiftDTO\DTO;

class ProductDTO extends DTO
{
    public function __construct(
        public string $name,
        public float $price,
        public bool $inStock,
        public string $category = 'general',
        public int $stockLevel = 0
    ) {}
}

echo "=== Validation & Default Values ===\n\n";

echo "1. With All Fields:\n";
$payload1 = [
    'name' => 'Premium Widget',
    'price' => '99.99',
    'in_stock' => true,
    'category' => 'electronics',
    'stock_level' => '50'
];

$product1 = ProductDTO::fromArray($payload1);
echo "  Name: " . $product1->name . "\n";
echo "  Price: $" . $product1->price . "\n";
echo "  In Stock: " . ($product1->inStock ? 'Yes' : 'No') . "\n";
echo "  Category: " . $product1->category . "\n";
echo "  Stock Level: " . $product1->stockLevel . "\n\n";

echo "2. With Default Values:\n";
$payload2 = [
    'name' => 'Basic Widget',
    'price' => '19.99',
    'in_stock' => 'true'
];

$product2 = ProductDTO::fromArray($payload2);
echo "  Name: " . $product2->name . "\n";
echo "  Price: $" . $product2->price . "\n";
echo "  In Stock: " . ($product2->inStock ? 'Yes' : 'No') . "\n";
echo "  Category: " . $product2->category . " (default)\n";
echo "  Stock Level: " . $product2->stockLevel . " (default)\n\n";

echo "3. Type Casting Examples:\n";
$payload3 = [
    'name' => 'Sale Item',
    'price' => '49.99',
    'in_stock' => 'yes',
    'category' => 'sale',
    'stock_level' => '100'
];

$product3 = ProductDTO::fromArray($payload3);
echo "  Name: " . $product3->name . "\n";
echo "  Price: $" . $product3->price . " (string to float)\n";
echo "  In Stock: " . ($product3->inStock ? 'Yes' : 'No') . " ('yes' to bool)\n";
echo "  Stock Level: " . $product3->stockLevel . " (string to int)\n\n";

echo "4. Required Field Validation (will throw error):\n";
try {
    $invalidPayload = [
        'name' => 'Invalid Product'
        // Missing 'price' and 'in_stock'
    ];
    $invalid = ProductDTO::fromArray($invalidPayload);
} catch (InvalidArgumentException $e) {
    echo "  Error: " . $e->getMessage() . "\n";
}