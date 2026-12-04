<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Method;

final class TaxedPrice extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'shippingMethodKey',
    ];

    /**
     * User-defined unique identifier of the [Shipping Method](ctp:api:type:ShippingMethod) in a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingMethodKey;
    public \CommercetoolsSDK\DTOs\Taxed\ItemPrice $taxedPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingMethodKey' => is_string($value) ? $this->shippingMethodKey = $value : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\ItemPrice($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
