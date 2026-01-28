<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/DTO.php';

use SwiftDTO\DTO;
use SwiftDTO\MapFrom;

class AddressDTO extends DTO
{
    public function __construct(
        public string $street,
        public string $city,
        public string $country
    ) {}
}

class UserDTO extends DTO
{
    public function __construct(
        #[MapFrom('user_id')]
        public readonly int $id,

        public string $fullName,

        public string $email,

        #[MapFrom('created_at')]
        public readonly \DateTimeImmutable $createdAt,

        public ?AddressDTO $address = null
    ) {}
}

echo "=== Serialization Examples ===\n\n";

$userPayload = [
    'user_id' => 123,
    'full_name' => 'John Doe',
    'email' => 'john@example.com',
    'created_at' => '2023-10-01 10:00:00',
    'address' => [
        'street' => '123 Main St',
        'city' => 'New York',
        'country' => 'USA'
    ]
];

$user = UserDTO::fromArray($userPayload);

echo "1. Original DTO:\n";
echo "  ID: " . $user->id . "\n";
echo "  Full Name: " . $user->fullName . "\n";
echo "  Email: " . $user->email . "\n";
echo "  Created At: " . $user->createdAt->format('Y-m-d H:i:s') . "\n";
echo "  Address: " . ($user->address ? $user->address->city : 'N/A') . "\n\n";

echo "2. To Array (snake_case keys):\n";
$array = $user->toArray();
print_r($array);

echo "\n3. JSON Encoding (uses jsonSerialize):\n";
$json = json_encode($user, JSON_PRETTY_PRINT);
echo $json . "\n";

echo "\n4. Round-trip Test (DTO -> Array -> DTO):\n";
$reconstructed = UserDTO::fromArray($array);
echo "  Original Name: " . $user->fullName . "\n";
echo "  Reconstructed Name: " . $reconstructed->fullName . "\n";
echo "  Match: " . ($user->fullName === $reconstructed->fullName ? 'Yes' : 'No') . "\n\n";

echo "5. Without Address (Optional Nested DTO):\n";
$userWithoutAddress = [
    'user_id' => 456,
    'full_name' => 'Jane Smith',
    'email' => 'jane@example.com',
    'created_at' => '2024-01-15 14:30:00'
];

$jane = UserDTO::fromArray($userWithoutAddress);
$janeArray = $jane->toArray();

echo "  JSON:\n";
echo json_encode($jane, JSON_PRETTY_PRINT) . "\n";

echo "\n6. DateTime Serialization Format:\n";
$dateValue = $array['created_at'];
echo "  Serialized: " . $dateValue . "\n";
echo "  Format: " . \DateTimeInterface::ATOM . "\n";
$deserialized = new \DateTimeImmutable($dateValue);
echo "  Deserialized: " . $deserialized->format('Y-m-d H:i:s') . "\n\n";

echo "7. Custom JSON Options:\n";
$compactJson = json_encode($user, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
echo "  Compact (no escapes): " . $compactJson . "\n";

$noPretty = json_encode($user);
echo "  No pretty print: " . substr($noPretty, 0, 100) . "...\n";

echo "\n8. Nested Array Serialization:\n";
$nestedArray = $user->toArray();
echo "  Top-level keys: " . implode(', ', array_keys($nestedArray)) . "\n";
echo "  Address keys: " . implode(', ', array_keys($nestedArray['address'])) . "\n";

echo "\n9. Type Preservation:\n";
echo "  Original ID type: " . gettype($user->id) . "\n";
echo "  Array ID type: " . gettype($array['id']) . "\n";
echo "  JSON ID type: " . (json_decode(json_encode(['id' => $user->id]), true)['id'] === $user->id ? 'number' : 'string') . "\n";