<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

/**
 * For Product Variant identification, either the `productId` and `variantId`, or `sku` must be provided.
 */
final class LineItemDraft extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    /**
     * Date and time (UTC) the Product Variant was added to the Cart.
     * If not set, it defaults to the current date and time.
     *
     * Optional for backwards compatibility reasons.
     * Format: date-time
     */
    public string $addedAt;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $distributionChannel;
    /**
     * User-defined identifier of the LineItem. Must be unique among LineItems in the Cart.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * `id` of the [Product](ctp:api:type:Product).
     */
    public string $productId;
    /**
     * Quantity of Product Variants to add to the Cart.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\LineItem\RecurrenceInfoDraft $recurrenceInfo;
    public \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft $shippingDetails;
    /**
     * `sku` of the [ProductVariant](ctp:api:type:ProductVariant).
     */
    public string $sku;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $supplyChannel;
    /**
     * `id` of the [ProductVariant](ctp:api:type:ProductVariant) in the Product.
     * If not provided, the Master Variant is used.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedAt' => is_string($value) ? $this->addedAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'recurrenceInfo' => $value instanceof \stdClass ? $this->recurrenceInfo = new \CommercetoolsSDK\DTOs\LineItem\RecurrenceInfoDraft($value) : parent::assignMember($name, $value),
            'shippingDetails' => $value instanceof \stdClass ? $this->shippingDetails = new \CommercetoolsSDK\DTOs\ItemShipping\DetailsDraft($value) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
