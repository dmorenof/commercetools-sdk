<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DiscountMatchQuery extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'price',
        'productId',
        'staged',
        'variantId',
    ];

    protected const array VALIDATION = [
        'variantId' => [
            'format' => 'int32',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Query\Price $price;
    /**
     * ID of the specified Product.
     */
    public string $productId;
    /**
     * Controls which [projected representation](/api/projects/productProjections#current--staged) is applied for the query.
     * Set to `true` for the `staged` Product Projection of the specified Product Variant, set to `false` for the `current` one.
     */
    public bool $staged;
    /**
     * ID of the specified Product Variant.
     * Format: int32
     */
    public int $variantId {
        set {
            $this->assigning('variantId', $value);
            $this->variantId = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Query\Price($value) : parent::assignMember($name, $value),
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
