<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/DTO.php';

use SwiftDTO\DTO;
use SwiftDTO\MapFrom;

class UserDTO extends DTO
{
    public function __construct(
        #[MapFrom('user_id')]
        public readonly int $id,

        #[MapFrom('user_name')]
        public readonly string $username,

        public string $email,

        #[MapFrom('created_at')]
        public readonly \DateTimeImmutable $createdAt,

        #[MapFrom('updated_at')]
        public readonly ?\DateTimeImmutable $updatedAt = null
    ) {}
}

$apiResponse = [
    'user_id' => 12345,
    'user_name' => 'johndoe',
    'email' => 'john@example.com',
    'created_at' => '2023-10-01 10:00:00',
    'updated_at' => '2024-01-15 14:30:00'
];

$user = UserDTO::fromArray($apiResponse);

echo "=== MapFrom Attribute Example ===\n\n";

echo "API Response Keys:\n";
print_r(array_keys($apiResponse));

echo "\nDTO Properties (Auto Mapped):\n";
echo "  ID: " . $user->id . "\n";
echo "  Username: " . $user->username . "\n";
echo "  Email: " . $user->email . "\n";
echo "  Created At: " . $user->createdAt->format('Y-m-d H:i:s') . "\n";
echo "  Updated At: " . $user->updatedAt->format('Y-m-d H:i:s') . "\n\n";

echo "=== To Array (Snake Case) ===\n";
print_r($user->toArray());

echo "\n=== Partial Response (without updated_at) ===\n";
$partialResponse = [
    'user_id' => 67890,
    'user_name' => 'janedoe',
    'email' => 'jane@example.com',
    'created_at' => '2024-01-20 09:00:00'
];

$jane = UserDTO::fromArray($partialResponse);
echo "  ID: " . $jane->id . "\n";
echo "  Username: " . $jane->username . "\n";
echo "  Email: " . $jane->email . "\n";
echo "  Created At: " . $jane->createdAt->format('Y-m-d H:i:s') . "\n";
echo "  Updated At: " . ($jane->updatedAt ? $jane->updatedAt->format('Y-m-d H:i:s') : 'N/A') . "\n";

echo "\n=== Mixed MapFrom + Auto Mapping ===\n";
class MixedDTO extends DTO
{
    public function __construct(
        #[MapFrom('api_id')]
        public readonly int $id,

        public string $name,

        #[MapFrom('is_active')]
        public readonly bool $isActive
    ) {}
}

$mixedPayload = [
    'api_id' => 999,
    'name' => 'Test Item',
    'is_active' => 'true'
];

$mixed = MixedDTO::fromArray($mixedPayload);
echo "  ID: " . $mixed->id . " (from api_id)\n";
echo "  Name: " . $mixed->name . " (from name)\n";
echo "  Is Active: " . ($mixed->isActive ? 'Yes' : 'No') . " (from is_active)\n";