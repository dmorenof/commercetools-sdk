<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class PasswordTokenCreatedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customerId',
        'expiresAt',
        'id',
        'invalidateOlderTokens',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Unique identifier of the Customer.
     */
    public string $customerId;
    /**
     * Date and time (UTC) the password token expires.
     * Format: date-time
     */
    public string $expiresAt;
    /**
     * Whether all password tokens issued previously for the Customer are invalidated.
     */
    public bool $invalidateOlderTokens;
    /**
     * Value of the token, present only if the token's validity is 60 minutes or less.
     */
    public string $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customerId' => is_string($value) ? $this->customerId = $value : parent::assignMember($name, $value),
            'expiresAt' => is_string($value) ? $this->expiresAt = $value : parent::assignMember($name, $value),
            'invalidateOlderTokens' => is_bool($value) ? $this->invalidateOlderTokens = $value : parent::assignMember($name, $value),
            'value' => is_string($value) ? $this->value = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
