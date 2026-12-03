<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class RemoveShippingMethodAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'shippingKey',
    ];

    /**
     * User-defined unique identifier of the Shipping Method to remove from the Cart.
     */
    public string $shippingKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
