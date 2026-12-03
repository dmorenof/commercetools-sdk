<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class CookiePolicyUrlSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `cookiePolicyUrl` of the [Store](ctp:api:type:Store) after the [Set Cookie Policy Url](ctp:api:type:StoreSetCookiePolicyUrlAction) update action.
     */
    public string $cookiePolicyUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'cookiePolicyUrl' => is_string($value) ? $this->cookiePolicyUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
