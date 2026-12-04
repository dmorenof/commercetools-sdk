<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Error;

final class ByExtension extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
    ];

    /**
     * Unique identifier of the Extension.
     */
    public string $id;
    /**
     * User-defined unique identifier of the Extension.
     */
    public string $key;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
