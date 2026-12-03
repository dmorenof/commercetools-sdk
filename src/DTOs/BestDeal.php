<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class BestDeal extends \CommercetoolsSDK\DTOs\Discount\TypeCombination
{
    public const array REQUIRED_FIELDS = [
        'chosenDiscountType',
        'type',
    ];

    /**
     * Discount type that offers the best deal; the value can be `ProductDiscount` or `CartDiscount`.
     *
     * [Direct Discounts](ctp:api:type:DirectDiscount) are indicated as `CartDiscount` when they offer the best deal.
     */
    public string $chosenDiscountType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'chosenDiscountType' => is_string($value) ? $this->chosenDiscountType = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
