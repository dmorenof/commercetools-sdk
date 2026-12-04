<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class PayloadNotIncluded extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'payloadType',
        'reason',
    ];

    /**
     * Value of the `type` field in the original payload.
     */
    public string $payloadType;
    /**
     * Reason the payload is not included. For example, the payload is too large, or its content is not supported by the Subscription destination.
     */
    public string $reason;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'payloadType' => is_string($value) ? $this->payloadType = $value : parent::assignMember($name, $value),
            'reason' => is_string($value) ? $this->reason = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
