<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Represents a [CartDiscount](ctp:api:type:CartDiscount) that is only associated with a single Cart or Order.
 */
final class DirectDiscount extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'value',
    ];

    /**
     * Unique identifier of the Direct Discount.
     */
    public string $id;
    /**
     * - If `true`, Direct Discounts compete against Product Discounts to apply the [best deal](/api/pricing-and-discounts-overview#best-deal).
     * - If `false`, Direct Discounts are ignored when calculating the best deal comparison, and are applied on top of the discount type that offers the best deal.
     *
     * This applies only when the [DiscountCombinationMode](ctp:api:type:DiscountCombinationMode) for the [Project](ctp:api:type:Project) is `BestDeal`.
     */
    public bool $participateInBestDealSelection;
    public \CommercetoolsSDK\DTOs\Cart\DiscountTarget $target;
    public \CommercetoolsSDK\DTOs\Cart\DiscountValue $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'participateInBestDealSelection' => is_bool($value) ? $this->participateInBestDealSelection = $value : parent::assignMember($name, $value),
            'target' => $value instanceof \stdClass ? $this->target = new \CommercetoolsSDK\DTOs\Cart\DiscountTarget($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
