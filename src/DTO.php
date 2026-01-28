<?php

declare(strict_types=1);

namespace SwiftDTO;

use DateTimeImmutable;
use DateTimeInterface;
use ReflectionClass;
use ReflectionNamedType;
use InvalidArgumentException;
use JsonSerializable;

#[\Attribute(\Attribute::TARGET_PARAMETER)]
class MapFrom
{
    public function __construct(public readonly string $key) {}
}

abstract class DTO implements JsonSerializable
{
    /** @var array<string, array<string, mixed>> */
    private static array $metadataCache = [];

    public static function fromArray(array $data): static
    {
        $class = static::class;
        $metadata = self::resolveMetadata($class);
        $args = [];

        foreach ($metadata['params'] as $name => $meta) {
            $sourceKey = $meta['map_from'] ?? $name;
            
            $val = $data[$sourceKey] 
                ?? $data[$meta['snake']] 
                ?? $data[$meta['camel']] 
                ?? null;

            if ($val === null) {
                if ($meta['has_default']) {
                    $args[] = $meta['default'];
                    continue;
                }
                if (!$meta['nullable']) {
                    throw new InvalidArgumentException("Missing required parameter: {$name}");
                }
                $args[] = null;
                continue;
            }

            $args[] = self::castValue($meta['type'], $val, $meta['is_dto']);
        }

        return new static(...$args);
    }

    private static function resolveMetadata(string $class): array
    {
        if (isset(self::$metadataCache[$class])) {
            return self::$metadataCache[$class];
        }

        $reflection = new ReflectionClass($class);
        $constructor = $reflection->getConstructor();
        
        $paramsMetadata = [];
        if ($constructor) {
            foreach ($constructor->getParameters() as $param) {
                $name = $param->getName();
                $type = $param->getType();
                $typeName = ($type instanceof ReflectionNamedType) ? $type->getName() : null;
                
                $mapAttr = $param->getAttributes(MapFrom::class);
                $mapFrom = !empty($mapAttr) ? $mapAttr[0]->newInstance()->key : null;

                $paramsMetadata[$name] = [
                    'map_from'    => $mapFrom,
                    'snake'       => self::camelToSnake($name),
                    'camel'       => $name,
                    'type'        => $typeName,
                    'nullable'    => $type?->allowsNull() ?? true,
                    'has_default' => $param->isDefaultValueAvailable(),
                    'default'     => $param->isDefaultValueAvailable() ? $param->getDefaultValue() : null,
                    'is_dto'      => $typeName && is_subclass_of($typeName, self::class),
                ];
            }
        }

        return self::$metadataCache[$class] = [
            'params' => $paramsMetadata,
            'props'  => array_map(fn($p) => $p->getName(), $reflection->getProperties())
        ];
    }

    private static function castValue(?string $type, mixed $value, bool $isDto): mixed
    {
        if ($value === null) return null;

        if ($isDto && is_array($value)) {
            /** @var DTO $type */
            return $type::fromArray($value);
        }

        return match ($type) {
            'int'   => (int) $value,
            'float' => (float) $value,
            'bool'  => is_bool($value) ? $value : filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'array' => is_string($value) ? (json_decode($value, true) ?? []) : (array) $value,
            DateTimeImmutable::class, DateTimeInterface::class => is_string($value) ? new DateTimeImmutable($value) : $value,
            default => $value,
        };
    }

    public function toArray(): array
    {
        $class = static::class;
        $metadata = self::resolveMetadata($class);
        $result = [];

        foreach ($metadata['params'] as $name => $meta) {
            $value = $this->{$name};
            $result[$meta['snake']] = $this->serializeValue($value);
        }

        return $result;
    }

    private function serializeValue(mixed $value): mixed
    {
        if ($value instanceof self) return $value->toArray();
        if ($value instanceof DateTimeInterface) return $value->format(DateTimeInterface::ATOM);
        if (is_array($value)) return array_map([$this, 'serializeValue'], $value);
        return $value;
    }

    public function jsonSerialize(): array { return $this->toArray(); }
    
    private static function camelToSnake(string $input): string {
        return strtolower((string)preg_replace('/(?<!^)[A-Z]/', '_$0', $input));
    }
}