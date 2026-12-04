<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class ResetPassword extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'newPassword',
        'tokenValue',
    ];

    /**
     * New password to be set.
     */
    public string $newPassword;
    /**
     * Value of the token to reset the Customer password.
     */
    public string $tokenValue;
    /**
     * Expected version of the Customer.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newPassword' => is_string($value) ? $this->newPassword = $value : parent::assignMember($name, $value),
            'tokenValue' => is_string($value) ? $this->tokenValue = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
