<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\LineItem;

final class QuantityBelowLimitError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
        'minCartQuantity',
        'quantity',
    ];

    /**
     * Reference to the Line Item that caused the error.
     */
    public string $lineItem;
    /**
     * The minimum quantity required for this Line Item.
     */
    public int $minCartQuantity;
    /**
     * The quantity that was requested.
     */
    public int $quantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItem' => is_string($value) ? $this->lineItem = $value : parent::assignMember($name, $value),
            'minCartQuantity' => is_int($value) ? $this->minCartQuantity = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
