<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class RefundPolicyUrlSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `refundPolicyUrl` of the [Store](ctp:api:type:Store) after the [Set Refund Policy Url](ctp:api:type:StoreSetRefundPolicyUrlAction) update action.
     */
    public string $refundPolicyUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'refundPolicyUrl' => is_string($value) ? $this->refundPolicyUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
