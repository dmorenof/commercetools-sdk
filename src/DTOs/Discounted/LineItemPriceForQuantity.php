<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discounted;

final class LineItemPriceForQuantity extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discountedPrice',
        'quantity',
    ];

    public \CommercetoolsSDK\DTOs\Discounted\LineItemPrice $discountedPrice;
    /**
     * Quantity of Line Items or Custom Line Items in the Cart.
     * Format: int64
     */
    public int $quantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discountedPrice' => $value instanceof \stdClass ? $this->discountedPrice = new \CommercetoolsSDK\DTOs\Discounted\LineItemPrice($value) : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
