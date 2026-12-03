<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class CookiePolicyUrlSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
