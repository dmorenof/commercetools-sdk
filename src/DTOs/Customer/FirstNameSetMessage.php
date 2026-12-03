<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class FirstNameSetMessage extends \CommercetoolsSDK\DTOs\Message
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
     * The `firstName` that was set during the [Set First Name](ctp:api:type:CustomerSetFirstNameAction) update action.
     */
    public string $firstName;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'firstName' => is_string($value) ? $this->firstName = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
