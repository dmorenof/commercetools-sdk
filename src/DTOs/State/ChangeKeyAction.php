<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\State;

final class ChangeKeyAction extends \CommercetoolsSDK\DTOs\State\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'key',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set.
     *
     * If set to an empty value, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * If the value is used by another State in the Project, a [DuplicateField](ctp:api:type:DuplicateFieldError) error is returned.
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
