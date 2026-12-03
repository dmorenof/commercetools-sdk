<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

final class ChangeKeyAction extends \CommercetoolsSDK\DTOs\Type\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'key',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set.
     * Must not be empty.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
