<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Contains synchronization activity information of the Order (like export or import).
 */
final class SyncInfo extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'channel',
        'syncedAt',
    ];

    public \CommercetoolsSDK\DTOs\Channel\Reference $channel;
    /**
     * Identifier of an external order instance, file, or other resource.
     */
    public string $externalId;
    /**
     * Date and time (UTC) the information was synced.
     * Format: date-time
     */
    public string $syncedAt;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            'syncedAt' => is_string($value) ? $this->syncedAt = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
