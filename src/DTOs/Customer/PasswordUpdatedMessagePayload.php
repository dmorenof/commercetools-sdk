<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class PasswordUpdatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'reset',
        'type',
    ];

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
