<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Method;

final class ExternalTaxRateDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'shippingMethodKey',
    ];

    /**
     * User-defined unique identifier of the Shipping Method in a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingMethodKey;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $taxRate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingMethodKey' => is_string($value) ? $this->shippingMethodKey = $value : parent::assignMember($name, $value),
            'taxRate' => $value instanceof \stdClass ? $this->taxRate = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
