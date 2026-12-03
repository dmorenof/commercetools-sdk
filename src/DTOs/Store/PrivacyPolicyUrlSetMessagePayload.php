<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class PrivacyPolicyUrlSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `privacyPolicyUrl` of the [Store](ctp:api:type:Store) after the [Set Privacy Policy Url](ctp:api:type:StoreSetPrivacyPolicyUrlAction) update action.
     */
    public string $privacyPolicyUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'privacyPolicyUrl' => is_string($value) ? $this->privacyPolicyUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
