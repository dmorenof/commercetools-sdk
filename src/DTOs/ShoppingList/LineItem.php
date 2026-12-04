<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShoppingList;

/**
 * ShoppingListLineItems are Line Items that contain references to [ProductVariants](ctp:api:type:ProductVariant) in a [Product](ctp:api:type:Product).
 *
 * In addition to standard [Reference Expansion](/general-concepts#reference-expansion), a ShoppingListLineItem offers expansion on `productSlug` and `variant`, defined with the query parameter `expand`.
 */
final class LineItem extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'addedAt',
        'id',
        'name',
        'productId',
        'productType',
        'published',
        'quantity',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    /**
     * Date and time (UTC) the ShoppingListLineItem was added to the ShoppingList.
     * Format: date-time
     */
    public string $addedAt;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * If the Product or Product Variant is deleted or unpublished, `deactivatedAt` is the date and time (UTC) this occurred.
     *
     * This data is updated in an [eventual consistent manner](/general-concepts#eventual-consistency) when the Product Variant cannot be ordered anymore.
     * Format: date-time
     */
    public string $deactivatedAt;
    /**
     * Unique identifier of the ShoppingListLineItem.
     */
    public string $id;
    /**
     * User-defined identifier of the ShoppingListLineItem. It is unique per [ShoppingList](ctp:api:type:ShoppingList).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Unique identifier of a [Product](ctp:api:type:Product).
     */
    public string $productId;
    public \CommercetoolsSDK\DTOs\LocalizedString $productSlug;
    public \CommercetoolsSDK\DTOs\Product\TypeReference $productType;
    /**
     * Whether the related [Product](ctp:api:type:Product) is published or not.
     *
     * This data is updated in an [eventual consistent manner](/general-concepts#eventual-consistency) when the Product's published status changes.
     */
    public bool $published;
    /**
     * Number of Products in the ShoppingListLineItem.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\Product\Variant $variant;
    /**
     * `id` of the [ProductVariant](ctp:api:type:ProductVariant) the ShoppingListLineItem refers to. If not set, the ShoppingListLineItem refers to the Master Variant.
     *
     * For a Project with [ProductCatalogModel](ctp:api:type:ProductCatalogModel) set to `Modular`, when `variantId` is not set, the ShoppingListLineItem refers to the Product's default [Variant](ctp:api:type:Variant) (`defaultVariant`) instead of the Master Variant. If no default Variant is set, the ShoppingListLineItem refers to the Variant with the lowest `variantId`.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedAt' => is_string($value) ? $this->addedAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'deactivatedAt' => is_string($value) ? $this->deactivatedAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'published' => is_bool($value) ? $this->published = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'variant' => $value instanceof \stdClass ? $this->variant = new \CommercetoolsSDK\DTOs\Product\Variant($value) : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
