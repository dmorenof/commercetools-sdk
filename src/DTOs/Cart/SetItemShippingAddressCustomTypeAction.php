<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetItemShippingAddressCustomTypeAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'addressKey',
    ];

    /**
     * `key` of the [Address](ctp:api:type:Address) in `itemShippingAddress`.
     */
    public string $addressKey;
    public \CommercetoolsSDK\DTOs\Field\Container $fields;
    public \CommercetoolsSDK\DTOs\Type\ResourceIdentifier $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addressKey' => is_string($value) ? $this->addressKey = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Type\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
