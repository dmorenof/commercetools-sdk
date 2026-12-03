<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class SetType extends \CommercetoolsSDK\DTOs\Attribute\Type
{
    public const array REQUIRED_FIELDS = [
        'elementType',
        'name',
    ];

    public \CommercetoolsSDK\DTOs\Attribute\Type $elementType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'elementType' => $value instanceof \stdClass ? $this->elementType = new \CommercetoolsSDK\DTOs\Attribute\Type($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
