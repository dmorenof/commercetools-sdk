<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class TermsOfServiceUrlSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `termsOfServiceUrl` of the [Store](ctp:api:type:Store) after the [Set Terms Of Service Url](ctp:api:type:StoreSetTermsOfServiceUrlAction) update action.
     */
    public string $termsOfServiceUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'termsOfServiceUrl' => is_string($value) ? $this->termsOfServiceUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
