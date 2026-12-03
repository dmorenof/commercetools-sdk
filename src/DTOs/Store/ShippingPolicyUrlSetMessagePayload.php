<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class ShippingPolicyUrlSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `shippingPolicyUrl` of the [Store](ctp:api:type:Store) after the [Set Shipping Policy Url](ctp:api:type:StoreSetShippingPolicyUrlAction) update action.
     */
    public string $shippingPolicyUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingPolicyUrl' => is_string($value) ? $this->shippingPolicyUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
