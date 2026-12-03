<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class PasswordUpdatedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'reset',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Whether the Customer's password was updated during the [Reset password](ctp:api:endpoint:/{projectKey}/customers/password/reset:POST) or [Change password](ctp:api:endpoint:/{projectKey}/customers/password:POST) flow.
     */
    public bool $reset;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reset' => is_bool($value) ? $this->reset = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
