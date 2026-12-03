<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class PrivacyPolicyUrlSetMessage extends \CommercetoolsSDK\DTOs\Message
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
