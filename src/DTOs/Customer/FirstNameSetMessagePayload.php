<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class FirstNameSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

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
