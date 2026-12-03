<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DiscountChangeIsActiveAction extends \CommercetoolsSDK\DTOs\Product\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'isActive',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set.
     * If set to `true`, the Discount will be applied to Product Prices.
     */
    public bool $isActive;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'isActive' => is_bool($value) ? $this->isActive = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
