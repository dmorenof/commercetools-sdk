<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class SetDiscountedPriceAction extends \CommercetoolsSDK\DTOs\StandalonePrice\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\Discounted\PriceDraft $discounted;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discounted' => $value instanceof \stdClass ? $this->discounted = new \CommercetoolsSDK\DTOs\Discounted\PriceDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
