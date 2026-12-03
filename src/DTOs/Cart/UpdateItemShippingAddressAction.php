<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class UpdateItemShippingAddressAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'address',
    ];

    public \CommercetoolsSDK\DTOs\Base\Address $address;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => $value instanceof \stdClass ? $this->address = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
