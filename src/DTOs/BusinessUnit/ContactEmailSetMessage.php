<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class ContactEmailSetMessage extends \CommercetoolsSDK\DTOs\Message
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
     * The contact email that was updated on the [Business Unit](ctp:api:type:BusinessUnit).
     */
    public string $contactEmail;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'contactEmail' => is_string($value) ? $this->contactEmail = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
