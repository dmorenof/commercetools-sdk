<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetShippingMethodTaxAmountAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\External\TaxAmountDraft $externalTaxAmount;
    /**
     * `key` of the [ShippingMethod](ctp:api:type:ShippingMethod) to update.
     * This is required and valid only for Carts with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     * An [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned if `shippingKey` is provided for Carts with `Single` [ShippingMode](ctp:api:type:ShippingMode), or omitted for Carts with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'externalTaxAmount' => $value instanceof \stdClass ? $this->externalTaxAmount = new \CommercetoolsSDK\DTOs\External\TaxAmountDraft($value) : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
