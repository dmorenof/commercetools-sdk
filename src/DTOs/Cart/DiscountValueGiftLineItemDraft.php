<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountValueGiftLineItemDraft extends \CommercetoolsSDK\DTOs\Cart\DiscountValueDraft
{
    public const array REQUIRED_FIELDS = [
        'product',
        'type',
        'variantId',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $distributionChannel;
    public \CommercetoolsSDK\DTOs\Product\ResourceIdentifier $product;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $supplyChannel;
    /**
     * [ProductVariant](ctp:api:type:ProductVariant) of the Product.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
