<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class EmailChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'email',
        'id',
        'lastModifiedAt',
        'oldEmail',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
