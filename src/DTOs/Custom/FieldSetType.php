<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class FieldSetType extends \CommercetoolsSDK\DTOs\Field\Type
{
    public const array REQUIRED_FIELDS = [
        'elementType',
        'name',
    ];

    public \CommercetoolsSDK\DTOs\Field\Type $elementType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'elementType' => $value instanceof \stdClass ? $this->elementType = new \CommercetoolsSDK\DTOs\Field\Type($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
