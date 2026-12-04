<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class Token extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customerId',
        'expiresAt',
        'id',
        'invalidateOlderTokens',
        'value',
    ];

    /**
     * Date and time (UTC) the token was initially created.
     * Format: date-time
     */
    public string $createdAt;
    /**
     * The `id` of the Customer.
     */
    public string $customerId;
    /**
     * Date and time (UTC) the token expires.
     * Format: date-time
     */
    public string $expiresAt;
    /**
     * Unique identifier of the token.
     */
    public string $id;
    /**
     * Whether all tokens issued previously for the Customer will be invalidated.
     */
    public bool $invalidateOlderTokens;
    /**
     * When the token is created, `lastModifiedAt` is set to `createdAt`.
     * Format: date-time
     */
    public string $lastModifiedAt;
    /**
     * Value of the token.
     */
    public string $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'invalidateOlderTokens' => is_bool($value) ? $this->invalidateOlderTokens = $value : parent::assignMember($name, $value),
            'lastModifiedAt' => is_string($value) ? $this->lastModifiedAt = $value : parent::assignMember($name, $value),
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
