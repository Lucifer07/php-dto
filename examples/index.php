<?php

declare(strict_types=1);

echo "=== PHP DTO Library - Examples ===\n\n";

$examples = [
    'basic_usage.php' => 'Basic Usage - Simple DTO creation and serialization',
    'nested_dtos.php' => 'Nested DTOs - Working with nested data structures',
    'validation.php' => 'Validation & Defaults - Type safety and default values',
    'map_from.php' => 'MapFrom Attribute - Custom field mapping',
    'collections.php' => 'Collections - Working with arrays and collections',
    'serialization.php' => 'Serialization - toArray and jsonSerialize methods'
];

echo "Available examples:\n\n";

foreach ($examples as $file => $description) {
    echo "  php $file\n";
    echo "    $description\n\n";
}

echo "Run any example:\n";
echo "  php examples/<filename>\n\n";

echo "Quick test (basic usage):\n";
echo "  php examples/basic_usage.php\n";