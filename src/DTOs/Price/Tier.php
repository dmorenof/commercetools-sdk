<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Price;

/**
 * A Price tier is selected instead of the default Price when a certain quantity of the [ProductVariant](ctp:api:type:ProductVariant) is [added to a Cart](/projects/carts#add-lineitem) and ordered.
 * _For example: the Price can be lower if more than 10 items are ordered._
 * If no Price tier is found for the Order quantity, the base Price is used.
 * A Price tier is applied for the entire quantity of a Product Variant put as [LineItem](ctp:api:type:LineItem) in a Cart as soon as the minimum quantity for the Price tier is reached.
 * The Price tier is applied per Line Item of the Product Variant. If, for example, the same Product Variant appears in the same Cart as several Line Items, (what can be achieved by different values of a Custom Field on the Line Items) for each Line Item the minimum quantity must be reached to get the Price tier.
 */
final class Tier extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'minimumQuantity',
        'value',
    ];

    /**
     * Minimum quantity this Price tier is valid for.
     *
     * The minimum quantity is always greater than or equal to 2. The base Price is interpreted as valid for a minimum quantity equal to 1.
     * A [Price](ctp:api:type:Price) or [StandalonePrice](ctp:api:type:StandalonePrice) cannot contain more than one tier with the same `minimumQuantity`.
     * Format: int64
     */
    public int $minimumQuantity;
    public \CommercetoolsSDK\DTOs\TypedMoney $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'minimumQuantity' => is_int($value) ? $this->minimumQuantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
