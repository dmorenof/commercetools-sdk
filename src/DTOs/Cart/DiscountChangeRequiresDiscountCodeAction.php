<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class DiscountChangeRequiresDiscountCodeAction extends \CommercetoolsSDK\DTOs\Cart\DiscountUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'requiresDiscountCode',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. If `true`, the Cart Discount can only be used with a [DiscountCode](ctp:api:type:DiscountCode).
     *
     * When set to `false`, if the number of active Cart Discounts without a Discount Code exceeds the [limit](/api/limits#cart-discounts), a [MaxCartDiscountsReached](ctp:api:type:MaxCartDiscountsReachedError) error is returned.
     */
    public bool $requiresDiscountCode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'requiresDiscountCode' => is_bool($value) ? $this->requiresDiscountCode = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
