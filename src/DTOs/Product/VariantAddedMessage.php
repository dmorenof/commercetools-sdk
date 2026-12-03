<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class VariantAddedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'staged',
        'type',
        'variant',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Whether the update was only applied to the staged [Product Projection](ctp:api:type:ProductProjection).
     */
    public bool $staged;
    public \CommercetoolsSDK\DTOs\Product\Variant $variant;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variant' => $value instanceof \stdClass ? $this->variant = new \CommercetoolsSDK\DTOs\Product\Variant($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
