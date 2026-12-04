<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CustomerResetPassword extends \SDKGenerator\Runtime\DTO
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

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'newPassword' => is_string($value) ? $this->newPassword = $value : parent::assignMember($name, $value),
            'tokenValue' => is_string($value) ? $this->tokenValue = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
