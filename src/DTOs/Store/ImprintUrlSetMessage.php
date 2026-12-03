<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class ImprintUrlSetMessage extends \CommercetoolsSDK\DTOs\Message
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
     * The `imprintUrl` of the [Store](ctp:api:type:Store) after the [Set Imprint Url](ctp:api:type:StoreSetImprintUrlAction) update action.
     */
    public string $imprintUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'imprintUrl' => is_string($value) ? $this->imprintUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
