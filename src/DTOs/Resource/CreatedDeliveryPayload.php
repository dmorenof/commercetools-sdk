<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Resource;

final class CreatedDeliveryPayload extends \CommercetoolsSDK\DTOs\Delivery\Payload
{
    public const array REQUIRED_FIELDS = [
        'modifiedAt',
        'notificationType',
        'projectKey',
        'resource',
        'version',
    ];

    /**
     * Date and time (UTC) the resource was last modified.
     * Format: date-time
     */
    public string $modifiedAt;
    /**
     * Last seen version of the resource.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'modifiedAt' => is_string($value) ? $this->modifiedAt = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
