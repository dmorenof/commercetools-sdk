<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\DirectDiscount;

/**
 * Represents a [CartDiscount](ctp:api:type:CartDiscount) that can only be associated with a single Cart or Order.
 *
 * For an introduction to Direct Discounts and to understand how they work, see the [Direct Discounts overview](/api/pricing-and-discounts-overview#direct-discounts).
 */
final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'value',
    ];

    /**
     * - If set to `true`, Direct Discounts compete against Product Discounts to apply the [best deal](/api/pricing-and-discounts-overview#best-deal).
     * - If set to `false`, Direct Discounts are ignored when calculating the best deal comparison, and are applied on top of the discount type that offers the best deal.
     *
     * This applies only when the [DiscountCombinationMode](ctp:api:type:DiscountCombinationMode) for the [Project](ctp:api:type:Project) is `BestDeal`.
     */
    public bool $participateInBestDealSelection;
    public \CommercetoolsSDK\DTOs\Cart\DiscountTarget $target;
    public \CommercetoolsSDK\DTOs\Cart\DiscountValueDraft $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'participateInBestDealSelection' => is_bool($value) ? $this->participateInBestDealSelection = $value : parent::assignMember($name, $value),
            'target' => $value instanceof \stdClass ? $this->target = new \CommercetoolsSDK\DTOs\Cart\DiscountTarget($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
