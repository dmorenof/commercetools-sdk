<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Duplicate;

final class FieldWithConflictingResourceError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'conflictingResource',
        'duplicateValue',
        'field',
        'message',
    ];

    public \CommercetoolsSDK\DTOs\Reference $conflictingResource;
    /**
     * Conflicting duplicate value.
     */
    public mixed $duplicateValue;
    /**
     * Name of the conflicting field.
     */
    public string $field;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
