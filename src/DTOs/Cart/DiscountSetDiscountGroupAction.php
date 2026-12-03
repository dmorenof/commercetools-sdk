<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountSetDiscountGroupAction extends \CommercetoolsSDK\DTOs\Cart\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Discount\GroupResourceIdentifier $discountGroup;
    /**
     * New value to set (between `0` and `1`) that determines the order in which the CartDiscounts are applied; a CartDiscount with a higher value is prioritized.
     *
     * Required if `discountGroup` is absent. If `discountGroup` is set, the CartDiscount will use the sort order of the DiscountGroup.
     */
    public string $sortOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'sortOrder' => is_string($value) ? $this->sortOrder = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
