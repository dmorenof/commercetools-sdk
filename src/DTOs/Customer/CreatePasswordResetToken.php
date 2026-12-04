<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class CreatePasswordResetToken extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'email',
    ];

    /**
     * Email address of the Customer treated as [case-insensitive](/api/customers-overview#email-case-insensitivity).
     */
    public string $email;
    /**
     * Whether all password tokens issued previously for the Customer will be invalidated.
     */
    public bool $invalidateOlderTokens;
    /**
     * Validity period of the generated token in minutes.
     * Format: int64
     */
    public int $ttlMinutes;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'invalidateOlderTokens' => is_bool($value) ? $this->invalidateOlderTokens = $value : parent::assignMember($name, $value),
            'ttlMinutes' => is_int($value) ? $this->ttlMinutes = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
