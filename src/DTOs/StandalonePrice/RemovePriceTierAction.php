<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class RemovePriceTierAction extends \CommercetoolsSDK\DTOs\StandalonePrice\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'minimumQuantity',
    ];

    /**
     * The `minimumQuantity` of the [PriceTier](ctp:api:type:PriceTier) to be removed from the `tiers` field of the [StandalonePrice](ctp:api:type:StandalonePrice).
     * Format: int64
     */
    public int $minimumQuantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'minimumQuantity' => is_int($value) ? $this->minimumQuantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
