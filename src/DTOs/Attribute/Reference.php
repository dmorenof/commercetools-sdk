<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class Reference extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
    ];

    /**
     * The Attribute's `name` as given in its [AttributeDefinition](ctp:api:type:AttributeDefinition).
     */
    public string $key;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
