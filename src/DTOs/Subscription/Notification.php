<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Subscription;

/**
 * All payloads for the [PlatformFormat](ctp:api:type:PlatformFormat) share these common fields.
 */
class Notification extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'notificationType',
    ];

    /**
     * Identifies the payload.
     */
    public string $notificationType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'notificationType' => is_string($value) ? $this->notificationType = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
