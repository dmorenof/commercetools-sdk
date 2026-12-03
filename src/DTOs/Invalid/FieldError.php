<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Invalid;

final class FieldError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'field',
        'invalidValue',
        'message',
    ];

    /**
     * Fixed set of allowed values for the field, if any.
     *
     * @var list<mixed>
     */
    public array $allowedValues;
    /**
     * Name of the field with the invalid value.
     */
    public string $field;
    /**
     * Value invalid for the field.
     */
    public mixed $invalidValue;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
