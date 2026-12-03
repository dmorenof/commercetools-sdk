<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Resource;

final class DeletedDeliveryPayload extends \CommercetoolsSDK\DTOs\Delivery\Payload
{
    public const array REQUIRED_FIELDS = [
        'modifiedAt',
        'notificationType',
        'projectKey',
        'resource',
        'version',
    ];

    /**
     * Whether the `dataErasure` [parameter](/api/gdpr#data-erasure-of-personal-data) on the `DELETE` request was set to `true`.
     */
    public bool $dataErasure;
    /**
     * Date and time (UTC) the resource was last deleted.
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
            'dataErasure' => is_bool($value) ? $this->dataErasure = $value : parent::assignMember($name, $value),
            'modifiedAt' => is_string($value) ? $this->modifiedAt = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
