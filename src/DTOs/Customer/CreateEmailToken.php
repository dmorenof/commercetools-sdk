<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class CreateEmailToken extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'ttlMinutes',
    ];

    /**
     * Unique identifier of the Customer.
     */
    public string $id;
    /**
     * Whether all email tokens issued previously for the Customer will be invalidated.
     */
    public bool $invalidateOlderTokens;
    /**
     * Validity period of the generated token in minutes.
     * Format: int64
     */
    public int $ttlMinutes;
    /**
     * Expected version of the Customer.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'invalidateOlderTokens' => is_bool($value) ? $this->invalidateOlderTokens = $value : parent::assignMember($name, $value),
            'ttlMinutes' => is_int($value) ? $this->ttlMinutes = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
