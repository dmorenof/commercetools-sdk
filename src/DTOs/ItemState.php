<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ItemState extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'quantity',
        'state',
    ];

    /**
     * Quantity of Line Items or Custom Line Items in this State.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\State\Reference $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
