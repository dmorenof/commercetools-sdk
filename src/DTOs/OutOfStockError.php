<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class OutOfStockError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'lineItems',
        'message',
        'skus',
    ];

    /**
     * Unique identifiers of the Line Items that are out of stock.
     */
    public \CommercetoolsSDK\Collections\StringCollection $lineItems;
    /**
     * SKUs of the Line Items that are out of stock.
     */
    public \CommercetoolsSDK\Collections\StringCollection $skus;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->lineItems = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'skus' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->skus = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
