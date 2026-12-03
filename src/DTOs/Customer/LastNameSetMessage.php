<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class LastNameSetMessage extends \CommercetoolsSDK\DTOs\Message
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
     * The `lastName` that was set during the [Set Last Name](ctp:api:type:CustomerSetLastNameAction) update action.
     */
    public string $lastName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lastName' => is_string($value) ? $this->lastName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
