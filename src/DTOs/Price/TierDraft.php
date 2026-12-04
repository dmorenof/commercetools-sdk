<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Price;

/**
 * Specifies a Price tier that applies when the minimum quantity for the [LineItem](ctp:api:type:LineItem) of a ProductVariant with the related Price is reached in a Cart.
 */
final class TierDraft extends \SDKGenerator\Runtime\DTO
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
     * In the case one of the constraint is not met an [InvalidField](ctp:api:type:InvalidFieldError) is returned.
     * Format: int64
     */
    public int $minimumQuantity;
    public \CommercetoolsSDK\DTOs\Money $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'minimumQuantity' => is_int($value) ? $this->minimumQuantity = $value : parent::assignMember($name, $value),
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
