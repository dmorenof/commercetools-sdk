<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class LastNameSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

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
