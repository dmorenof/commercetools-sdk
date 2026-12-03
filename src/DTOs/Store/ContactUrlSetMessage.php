<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class ContactUrlSetMessage extends \CommercetoolsSDK\DTOs\Message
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
