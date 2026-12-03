<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class ContactEmailSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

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
