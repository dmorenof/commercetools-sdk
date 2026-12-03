<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Address extends \CommercetoolsSDK\DTOs\Base\Address
{
    public const array REQUIRED_FIELDS = [
        'country',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
