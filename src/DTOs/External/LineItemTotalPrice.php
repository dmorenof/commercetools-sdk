<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\External;

final class LineItemTotalPrice extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'price',
        'totalPrice',
    ];

    public \CommercetoolsSDK\DTOs\Money $price;
    public \CommercetoolsSDK\DTOs\Money $totalPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'totalPrice' => $value instanceof \stdClass ? $this->totalPrice = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
