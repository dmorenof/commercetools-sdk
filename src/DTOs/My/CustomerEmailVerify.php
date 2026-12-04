<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class CustomerEmailVerify extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'tokenValue',
    ];

    /**
     * Value of the token to verify Customer email.
     */
    public string $tokenValue;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tokenValue' => is_string($value) ? $this->tokenValue = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
