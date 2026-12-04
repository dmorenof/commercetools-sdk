<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

/**
 * Excerpt of the Order extracting the total and the taxed price.
 */
final class Excerpt extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'totalPrice',
        'version',
    ];

    public \CommercetoolsSDK\DTOs\Taxed\Price $taxedPrice;
    public \CommercetoolsSDK\DTOs\TypedMoney $totalPrice;
    /**
     * Current version of the Order.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\Price($value) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
