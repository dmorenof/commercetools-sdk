<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class GroupRemoveAttributeAction extends \CommercetoolsSDK\DTOs\Attribute\GroupUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attribute',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Attribute\Reference $attribute;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attribute' => $value instanceof \stdClass ? $this->attribute = new \CommercetoolsSDK\DTOs\Attribute\Reference($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
