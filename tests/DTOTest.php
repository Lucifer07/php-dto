<?php

declare(strict_types=1);

namespace SwiftDTO\Tests;

use PHPUnit\Framework\TestCase;
use SwiftDTO\DTO;
use SwiftDTO\MapFrom;

class UserDTO extends DTO
{
    public function __construct(
        public string $name,
        public string $email,
        public int $age,
        public ?string $address = null
    ) {}
}

class AddressDTO extends DTO
{
    public function __construct(
        public string $street,
        public string $city,
        public string $country
    ) {}
}

class UserWithAddressDTO extends DTO
{
    public function __construct(
        public string $name,
        public string $email,
        public AddressDTO $address
    ) {}
}

class UserWithMapFromDTO extends DTO
{
    public function __construct(
        #[MapFrom('user_id')]
        public readonly int $id,

        #[MapFrom('user_name')]
        public readonly string $username,

        public string $email
    ) {}
}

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

class DTOTest extends TestCase
{
    public function testCanCreateFromArray()
    {
        $dto = UserDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30,
            'address' => '123 Main St'
        ]);

        $this->assertInstanceOf(UserDTO::class, $dto);
        $this->assertEquals('John Doe', $dto->name);
        $this->assertEquals('john@example.com', $dto->email);
        $this->assertEquals(30, $dto->age);
        $this->assertEquals('123 Main St', $dto->address);
    }

    public function testAutoMappingSnakeCase()
    {
        $dto = UserDTO::fromArray([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'age' => 25
        ]);

        $this->assertEquals('Jane Doe', $dto->name);
        $this->assertEquals('jane@example.com', $dto->email);
        $this->assertEquals(25, $dto->age);
    }

    public function testAutoMappingCamelCase()
    {
        $dto = UserDTO::fromArray([
            'name' => 'Bob Smith',
            'email' => 'bob@example.com',
            'age' => 35
        ]);

        $this->assertEquals('Bob Smith', $dto->name);
        $this->assertEquals('bob@example.com', $dto->email);
        $this->assertEquals(35, $dto->age);
    }

    public function testConvertToArray()
    {
        $dto = UserDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30
        ]);

        $array = $dto->toArray();

        $this->assertIsArray($array);
        $this->assertEquals('John Doe', $array['name']);
        $this->assertEquals('john@example.com', $array['email']);
        $this->assertEquals(30, $array['age']);
        $this->assertArrayHasKey('address', $array);
        $this->assertNull($array['address']);
    }

    public function testJsonSerializable()
    {
        $dto = UserDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30
        ]);

        $json = json_encode($dto);
        $this->assertJson($json);

        $data = json_decode($json, true);
        $this->assertEquals('John Doe', $data['name']);
        $this->assertEquals('john@example.com', $data['email']);
        $this->assertEquals(30, $data['age']);
    }

    public function testDirectPropertyAccess()
    {
        $dto = UserDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30
        ]);

        $this->assertEquals('John Doe', $dto->name);
        $this->assertEquals('john@example.com', $dto->email);
        $this->assertEquals(30, $dto->age);
        $this->assertNull($dto->address);
    }

    public function testOptionalFieldWithDefault()
    {
        $dto = UserDTO::fromArray([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'age' => 25
        ]);

        $this->assertNull($dto->address);

        $dtoWithAddress = UserDTO::fromArray([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'age' => 25,
            'address' => '123 Main St'
        ]);

        $this->assertEquals('123 Main St', $dtoWithAddress->address);
    }

    public function testNestedDTO()
    {
        $dto = UserWithAddressDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'address' => [
                'street' => '123 Main St',
                'city' => 'New York',
                'country' => 'USA'
            ]
        ]);

        $this->assertEquals('John Doe', $dto->name);
        $this->assertInstanceOf(AddressDTO::class, $dto->address);
        $this->assertEquals('New York', $dto->address->city);
        $this->assertEquals('USA', $dto->address->country);
    }

    public function testNestedDtoToArray()
    {
        $dto = UserWithAddressDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'address' => [
                'street' => '123 Main St',
                'city' => 'New York',
                'country' => 'USA'
            ]
        ]);

        $array = $dto->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('address', $array);
        $this->assertIsArray($array['address']);
        $this->assertEquals('New York', $array['address']['city']);
        $this->assertEquals('USA', $array['address']['country']);
    }

    public function testMapFromAttribute()
    {
        $dto = UserWithMapFromDTO::fromArray([
            'user_id' => 123,
            'user_name' => 'johndoe',
            'email' => 'john@example.com'
        ]);

        $this->assertEquals(123, $dto->id);
        $this->assertEquals('johndoe', $dto->username);
        $this->assertEquals('john@example.com', $dto->email);
    }

    public function testMapFromToArray()
    {
        $dto = UserWithMapFromDTO::fromArray([
            'user_id' => 123,
            'user_name' => 'johndoe',
            'email' => 'john@example.com'
        ]);

        $array = $dto->toArray();

        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('username', $array);
        $this->assertArrayHasKey('email', $array);
        $this->assertEquals(123, $array['id']);
        $this->assertEquals('johndoe', $array['username']);
    }

    public function testTypeCastingInt()
    {
        $dto = UserDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => '30',
            'address' => '123 Main St'
        ]);

        $this->assertIsInt($dto->age);
        $this->assertEquals(30, $dto->age);
    }

    public function testTypeCastingBool()
    {
        $dto = UserDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30,
            'address' => 'true'
        ]);

        $this->assertIsString($dto->address);

        $product = ProductDTO::fromArray([
            'name' => 'Widget',
            'price' => '99.99',
            'in_stock' => 'yes'
        ]);

        $this->assertIsBool($product->inStock);
        $this->assertTrue($product->inStock);
    }

    public function testTypeCastingFloat()
    {
        $dto = ProductDTO::fromArray([
            'name' => 'Widget',
            'price' => '99.99',
            'in_stock' => true
        ]);

        $this->assertIsFloat($dto->price);
        $this->assertEquals(99.99, $dto->price);
    }

    public function testDefaultValue()
    {
        $dto = ProductDTO::fromArray([
            'name' => 'Widget',
            'price' => 19.99,
            'in_stock' => true
        ]);

        $this->assertEquals('general', $dto->category);
        $this->assertEquals(0, $dto->stockLevel);
    }

    public function testMissingRequiredParameterThrowsException()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Missing required parameter: name');

        UserDTO::fromArray([
            'email' => 'john@example.com',
            'age' => 30
        ]);
    }

    public function testDateTimeHandling()
    {
        $userDto = new class('John Doe', 'john@example.com', 30) extends DTO {
            public function __construct(
                public string $name,
                public string $email,
                public int $age,
                public ?\DateTimeImmutable $createdAt = null
            ) {}
        };

        $dto = $userDto::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30,
            'created_at' => '2023-10-01 10:00:00'
        ]);

        $this->assertInstanceOf(\DateTimeImmutable::class, $dto->createdAt);
        $this->assertEquals('2023-10-01 10:00:00', $dto->createdAt->format('Y-m-d H:i:s'));
    }

    public function testDateTimeToArray()
    {
        $userDto = new class('John Doe', 'john@example.com', 30) extends DTO {
            public function __construct(
                public string $name,
                public string $email,
                public int $age,
                public ?\DateTimeImmutable $createdAt = null
            ) {}
        };

        $dto = $userDto::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30,
            'created_at' => '2023-10-01 10:00:00'
        ]);

        $array = $dto->toArray();

        $this->assertArrayHasKey('created_at', $array);
        $this->assertIsString($array['created_at']);
    }

    public function testRoundTrip()
    {
        $originalData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30,
            'address' => '123 Main St'
        ];

        $dto = UserDTO::fromArray($originalData);
        $array = $dto->toArray();
        $dto2 = UserDTO::fromArray($array);

        $this->assertEquals($dto->name, $dto2->name);
        $this->assertEquals($dto->email, $dto2->email);
        $this->assertEquals($dto->age, $dto2->age);
        $this->assertEquals($dto->address, $dto2->address);
    }

    public function testJsonRoundTrip()
    {
        $dto = UserDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30,
            'address' => '123 Main St'
        ]);

        $json = json_encode($dto);
        $data = json_decode($json, true);
        $dto2 = UserDTO::fromArray($data);

        $this->assertEquals($dto->name, $dto2->name);
        $this->assertEquals($dto->email, $dto2->email);
        $this->assertEquals($dto->age, $dto2->age);
    }

    public function testNullValueForNullableField()
    {
        $dto = UserDTO::fromArray([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 30
        ]);

        $this->assertNull($dto->address);

        $array = $dto->toArray();
        $this->assertArrayHasKey('address', $array);
        $this->assertNull($array['address']);
    }

    public function testArrayFieldType()
    {
        $testDto = new class('Test', 'test@example.com', 30) extends DTO {
            public function __construct(
                public string $name,
                public string $email,
                public int $age,
                public array $tags = []
            ) {}
        };

        $dto = $testDto::fromArray([
            'name' => 'Test',
            'email' => 'test@example.com',
            'age' => 30,
            'tags' => ['tag1', 'tag2', 'tag3']
        ]);

        $this->assertIsArray($dto->tags);
        $this->assertCount(3, $dto->tags);
    }

    public function testStringArrayToJson()
    {
        $testDto = new class('Test', 'test@example.com', 30) extends DTO {
            public function __construct(
                public string $name,
                public string $email,
                public int $age,
                public array $tags = []
            ) {}
        };

        $dto = $testDto::fromArray([
            'name' => 'Test',
            'email' => 'test@example.com',
            'age' => 30,
            'tags' => '["tag1", "tag2", "tag3"]'
        ]);

        $this->assertIsArray($dto->tags);
        $this->assertCount(3, $dto->tags);
    }

    public function testBoolFromStringValues()
    {
        $testDto = new class('', '', 0, false) extends DTO {
            public function __construct(
                public string $name,
                public string $email,
                public int $age,
                public bool $isActive
            ) {}
        };
        $testDtoClass = get_class($testDto);

        $trueValues = ['true', '1', 'yes', 'on', 'TRUE'];
        foreach ($trueValues as $value) {
            $dto = $testDtoClass::fromArray([
                'name' => 'Test',
                'email' => 'test@example.com',
                'age' => 30,
                'is_active' => $value
            ]);
            $this->assertTrue($dto->isActive, "Value '$value' should be true");
        }

        $falseValues = ['false', '0', 'no', 'off', 'FALSE', ''];
        foreach ($falseValues as $value) {
            $dto = $testDtoClass::fromArray([
                'name' => 'Test',
                'email' => 'test@example.com',
                'age' => 30,
                'is_active' => $value
            ]);
            $this->assertFalse($dto->isActive, "Value '$value' should be false");
        }
    }

    public function testNestedDtoCollection()
    {
        $testDto = new class('Test') extends DTO {
            public function __construct(
                public string $name,
                public array $addresses = []
            ) {}
        };

        $dto = $testDto::fromArray([
            'name' => 'Test User',
            'addresses' => [
                ['street' => '123 Main St', 'city' => 'New York', 'country' => 'USA'],
                ['street' => '456 Oak Ave', 'city' => 'Boston', 'country' => 'USA']
            ]
        ]);

        $this->assertIsArray($dto->addresses);
        $this->assertCount(2, $dto->addresses);
    }

    public function testMixedMapFromAndAutoMapping()
    {
        $testDtoInstance = new class(0, '', false) extends DTO {
            public function __construct(
                #[MapFrom('api_id')]
                public readonly int $id,

                public string $name,

                #[MapFrom('is_active')]
                public readonly bool $isActive
            ) {}
        };
        $testDtoClass = get_class($testDtoInstance);

        $dto = $testDtoClass::fromArray([
            'api_id' => 999,
            'name' => 'Test Item',
            'is_active' => 'true'
        ]);

        $this->assertEquals(999, $dto->id);
        $this->assertEquals('Test Item', $dto->name);
        $this->assertTrue($dto->isActive);

        $array = $dto->toArray();
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('name', $array);
        $this->assertArrayHasKey('is_active', $array);
    }

    public function testReadOnlyProperties()
    {
        $dto = UserWithMapFromDTO::fromArray([
            'user_id' => 123,
            'user_name' => 'johndoe',
            'email' => 'john@example.com'
        ]);

        $this->assertEquals(123, $dto->id);
        $this->assertEquals('johndoe', $dto->username);

        try {
            $dto->id = 456;
            $this->fail('Should not be able to set readonly property');
        } catch (\Error $e) {
            $this->assertStringContainsString('Cannot modify readonly property', $e->getMessage());
        }
    }

    public function testIntPropertyFromFloatString()
    {
        $dto = UserDTO::fromArray([
            'name' => 'Test',
            'email' => 'test@example.com',
            'age' => '30.5'
        ]);

        $this->assertIsInt($dto->age);
        $this->assertEquals(30, $dto->age);
    }

    public function testFloatPropertyFromIntString()
    {
        $dto = ProductDTO::fromArray([
            'name' => 'Widget',
            'price' => '99',
            'in_stock' => true
        ]);

        $this->assertIsFloat($dto->price);
        $this->assertEquals(99.0, $dto->price);
    }

    public function testArrayPropertyFromNonArray()
    {
        $testDto = new class('Test') extends DTO {
            public function __construct(
                public string $name,
                public array $tags = []
            ) {}
        };
        $testDtoClass = get_class($testDto);

        $dto = $testDtoClass::fromArray([
            'name' => 'Test',
            'tags' => 'not-an-array'
        ]);

        $this->assertIsArray($dto->tags);
    }

    public function testNullableDateTime()
    {
        $testDto = new class('Test', 'test@example.com', 30) extends DTO {
            public function __construct(
                public string $name,
                public string $email,
                public int $age,
                public ?\DateTimeImmutable $createdAt = null
            ) {}
        };
        $testDtoClass = get_class($testDto);

        $dto = $testDtoClass::fromArray([
            'name' => 'Test',
            'email' => 'test@example.com',
            'age' => 30
        ]);

        $this->assertNull($dto->createdAt);

        $array = $dto->toArray();
        $this->assertNull($array['created_at']);
    }

    public function testSnakeCaseOutput()
    {
        $testDto = new class('John', 'john@example.com', 30) extends DTO {
            public function __construct(
                public string $firstName,
                public string $emailAddress,
                public int $ageYears
            ) {}
        };
        $testDtoClass = get_class($testDto);

        $dto = $testDtoClass::fromArray([
            'first_name' => 'John',
            'email_address' => 'john@example.com',
            'age_years' => 30
        ]);

        $array = $dto->toArray();

        $this->assertArrayHasKey('first_name', $array);
        $this->assertArrayHasKey('email_address', $array);
        $this->assertArrayHasKey('age_years', $array);
    }
}