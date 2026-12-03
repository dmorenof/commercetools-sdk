<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DiscountValueRelative extends \CommercetoolsSDK\DTOs\Product\DiscountValue
{
    public const array REQUIRED_FIELDS = [
        'permyriad',
        'type',
    ];

    /**
     * Fraction (per ten thousand) the price is reduced by. For example, `1000` will result in a 10% price reduction.
     * Format: int64
     */
    public int $permyriad;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'permyriad' => is_int($value) ? $this->permyriad = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
