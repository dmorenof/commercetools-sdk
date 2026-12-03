<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\LineItem;

final class QuantityAboveLimitError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'maxCartQuantity',
        'message',
        'quantity',
    ];

    /**
     * Reference to the Line Item that caused the error.
     */
    public string $lineItem;
    /**
     * The maximum quantity allowed for this Line Item.
     */
    public int $maxCartQuantity;
    /**
     * The quantity that was requested.
     */
    public int $quantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItem' => is_string($value) ? $this->lineItem = $value : parent::assignMember($name, $value),
            'maxCartQuantity' => is_int($value) ? $this->maxCartQuantity = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
