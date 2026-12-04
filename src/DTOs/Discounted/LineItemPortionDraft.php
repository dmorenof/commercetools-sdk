<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discounted;

final class LineItemPortionDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discount',
        'discountedAmount',
    ];

    public \CommercetoolsSDK\DTOs\Reference $discount;
    public \CommercetoolsSDK\DTOs\TypedMoneyDraft $discountedAmount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discountedAmount' => $value instanceof \stdClass ? $this->discountedAmount = new \CommercetoolsSDK\DTOs\TypedMoneyDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
