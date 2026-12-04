<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discounted;

final class PriceDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discount',
        'value',
    ];

    public \CommercetoolsSDK\DTOs\Product\DiscountReference $discount;
    public \CommercetoolsSDK\DTOs\Money $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
