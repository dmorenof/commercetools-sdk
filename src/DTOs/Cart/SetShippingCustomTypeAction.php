<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetShippingCustomTypeAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\Field\Container $fields;
    /**
     * The `shippingKey` of the [Shipping](ctp:api:type:Shipping) to customize. Used to specify which Shipping Method to customize
     * on a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     * Leave this empty to customize the one and only ShippingMethod on a `Single` ShippingMode Cart.
     */
    public string $shippingKey;
    public \CommercetoolsSDK\DTOs\Type\ResourceIdentifier $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Type\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
