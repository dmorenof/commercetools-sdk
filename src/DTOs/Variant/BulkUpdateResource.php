<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * A lightweight reference containing the `id` and updated `version` of a Variant after a successful bulk update.
 */
final class BulkUpdateResource extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'version',
    ];

    /**
     * Unique identifier of the updated Variant.
     */
    public string $id;
    /**
     * The new version of the Variant after the update.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
