<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class SkuSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'product',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'staged',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * The previous SKU of the Variant.
     */
    public string $oldSku;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * The SKU that was set on the Variant.
     */
    public string $sku;
    /**
     * Whether the update was only applied to the staged Variant.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldSku' => is_string($value) ? $this->oldSku = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
