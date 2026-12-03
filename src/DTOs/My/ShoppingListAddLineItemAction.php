<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class ShoppingListAddLineItemAction extends \CommercetoolsSDK\DTOs\My\ShoppingListUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Date and time the TextLineItem is added to the [ShoppingList](ctp:api:type:ShoppingList). If not set, the current date and time (UTC) is used.
     * Format: date-time
     */
    public string $addedAt;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * User-defined identifier of the ShoppingListLineItem. Must be unique per [ShoppingList](ctp:api:type:ShoppingList).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Unique identifier of a [Product](ctp:api:type:Product).
     */
    public string $productId;
    /**
     * Number of Products in the [ShoppingListLineItem](ctp:api:type:ShoppingListLineItem).
     * Format: int64
     */
    public int $quantity;
    /**
     * `sku` of the [ProductVariant](ctp:api:type:ProductVariant).
     */
    public string $sku;
    /**
     * `id` of the [ProductVariant](ctp:api:type:ProductVariant). If not set, the ShoppingListLineItem refers to the Master Variant.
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
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
