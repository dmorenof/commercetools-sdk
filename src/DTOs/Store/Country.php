<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class Country extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'code',
    ];

    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $code;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
