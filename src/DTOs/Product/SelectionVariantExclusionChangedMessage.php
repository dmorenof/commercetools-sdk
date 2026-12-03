<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SelectionVariantExclusionChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'product',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Product\VariantExclusion $newVariantExclusion;
    public \CommercetoolsSDK\DTOs\Product\VariantExclusion $oldVariantExclusion;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newVariantExclusion' => $value instanceof \stdClass ? $this->newVariantExclusion = new \CommercetoolsSDK\DTOs\Product\VariantExclusion($value) : parent::assignMember($name, $value),
            'oldVariantExclusion' => $value instanceof \stdClass ? $this->oldVariantExclusion = new \CommercetoolsSDK\DTOs\Product\VariantExclusion($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
