<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class DateOfBirthSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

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
