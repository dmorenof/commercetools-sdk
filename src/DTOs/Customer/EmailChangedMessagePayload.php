<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class EmailChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'email',
        'oldEmail',
        'type',
    ];

    /**
     * The `email` that was set during the [Change Email](ctp:api:type:CustomerChangeEmailAction) update action.
     */
    public string $email;
    /**
     * The `email` that was set before the [Change Email](ctp:api:type:CustomerChangeEmailAction) update action.
     */
    public string $oldEmail;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'oldEmail' => is_string($value) ? $this->oldEmail = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
