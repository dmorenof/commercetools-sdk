<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class InvalidFieldError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'field',
        'invalidValue',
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
