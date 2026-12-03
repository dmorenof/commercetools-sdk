<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TypeAddAttributeDefinitionAction extends \CommercetoolsSDK\DTOs\Product\TypeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attribute',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Attribute\DefinitionDraft $attribute;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attribute' => $value instanceof \stdClass ? $this->attribute = new \CommercetoolsSDK\DTOs\Attribute\DefinitionDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
