<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class ContactUrlSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * The `contactUrl` of the [Store](ctp:api:type:Store) after the [Set Contact Url](ctp:api:type:StoreSetContactUrlAction) update action.
     */
    public string $contactUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'contactUrl' => is_string($value) ? $this->contactUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
