<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class RemoveItemShippingAddressAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'addressKey',
    ];

    /**
     * `key` of the Address to remove from `itemShippingAddresses`.
     */
    public string $addressKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addressKey' => is_string($value) ? $this->addressKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
