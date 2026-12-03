<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetDirectDiscountsIgnoreCartDiscountsAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * - If `true`, only [Direct Discounts](ctp:api:type:DirectDiscount) apply to the Order. Matching [Cart Discounts](ctp:api:type:CartDiscount) are ignored, and Discount Codes cannot be added.
     *
     * The value can be set to `true` only if the Order does not have both `discountCodes` and `directDiscounts`.
     * - If `false`, Cart Discounts, Discount Codes, and Direct Discounts apply to the Order.
     */
    public bool $directDiscountsIgnoreCartDiscounts;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'directDiscountsIgnoreCartDiscounts' => is_bool($value) ? $this->directDiscountsIgnoreCartDiscounts = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
