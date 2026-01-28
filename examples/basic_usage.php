<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/DTO.php';

use SwiftDTO\DTO;

class UserDTO extends DTO
{
    public function __construct(
        public string $fullName,
        public int $age,
        public bool $isActive,
        public \DateTimeImmutable $createdAt
    ) {}
}

$payload = [
    'full_name' => 'John Doe',
    'age' => 30,
    'is_active' => 'true',
    'created_at' => '2023-10-01 10:00:00'
];

$user = UserDTO::fromArray($payload);

echo "=== Basic Usage Example ===\n\n";

echo "Full Name: " . $user->fullName . "\n";
echo "Age: " . $user->age . "\n";
echo "Is Active: " . ($user->isActive ? 'Yes' : 'No') . "\n";
echo "Created At: " . $user->createdAt->format('Y-m-d H:i:s') . "\n\n";

echo "=== To Array ===\n";
print_r($user->toArray());

echo "\n=== JSON Serialization ===\n";
echo json_encode($user, JSON_PRETTY_PRINT) . "\n";

echo "\n=== CamelCase Input (Auto Mapping) ===\n";
$camelPayload = [
    'fullName' => 'Jane Smith',
    'age' => 25,
    'isActive' => false,
    'createdAt' => '2024-01-15 14:30:00'
];

$jane = UserDTO::fromArray($camelPayload);
echo "Full Name: " . $jane->fullName . "\n";
echo "Age: " . $jane->age . "\n";
echo "Is Active: " . ($jane->isActive ? 'Yes' : 'No') . "\n";