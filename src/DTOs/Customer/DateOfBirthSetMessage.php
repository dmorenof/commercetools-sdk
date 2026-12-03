<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class DateOfBirthSetMessage extends \CommercetoolsSDK\DTOs\Message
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
     * The `dateOfBirth` that was set during the [Set Date of Birth](ctp:api:type:CustomerSetDateOfBirthAction) update action.
     * Format: date
     */
    public string $dateOfBirth;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'dateOfBirth' => is_string($value) ? $this->dateOfBirth = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
