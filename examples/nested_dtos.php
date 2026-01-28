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
        public string $zipCode
    ) {}
}

class ContactDTO extends DTO
{
    public function __construct(
        public string $email,
        public ?string $phone = null
    ) {}
}

class UserDTO extends DTO
{
    public function __construct(
        public string $fullName,
        public int $age,
        public AddressDTO $address,
        public ContactDTO $contact
    ) {}
}

$payload = [
    'full_name' => 'John Doe',
    'age' => 30,
    'address' => [
        'street' => '123 Main St',
        'city' => 'New York',
        'zip_code' => '10001'
    ],
    'contact' => [
        'email' => 'john@example.com',
        'phone' => '+1234567890'
    ]
];

$user = UserDTO::fromArray($payload);

echo "=== Nested DTOs Example ===\n\n";

echo "User: " . $user->fullName . " (Age: " . $user->age . ")\n\n";

echo "Address:\n";
echo "  Street: " . $user->address->street . "\n";
echo "  City: " . $user->address->city . "\n";
echo "  Zip Code: " . $user->address->zipCode . "\n\n";

echo "Contact:\n";
echo "  Email: " . $user->contact->email . "\n";
echo "  Phone: " . ($user->contact->phone ?? 'N/A') . "\n\n";

echo "=== Full Array ===\n";
print_r($user->toArray());

echo "\n=== JSON ===\n";
echo json_encode($user, JSON_PRETTY_PRINT) . "\n";

echo "\n=== Without Phone (Optional Field) ===\n";
$payloadWithoutPhone = [
    'full_name' => 'Jane Smith',
    'age' => 25,
    'address' => [
        'street' => '456 Oak Ave',
        'city' => 'Boston',
        'zip_code' => '02101'
    ],
    'contact' => [
        'email' => 'jane@example.com'
    ]
];

$jane = UserDTO::fromArray($payloadWithoutPhone);
echo "Email: " . $jane->contact->email . "\n";
echo "Phone: " . ($jane->contact->phone ?? 'N/A') . "\n";