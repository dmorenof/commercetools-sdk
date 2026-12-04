<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * Identifies a single Variant to be updated in a bulk update request.
 * Provide either `id` or `key` to identify the Variant.
 */
final class BulkUpdateItem extends \SDKGenerator\Runtime\DTO
{
    /**
     * Unique identifier of the Variant to update. Either `id` or `key` must be provided.
     */
    public string $id;
    /**
     * User-defined unique identifier of the Variant to update. Either `id` or `key` must be provided.
     */
    public string $key;
    /**
     * Expected version of the Variant. Required when the `versionControl` query parameter is `On` (the default).
     * If the version does not match, a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error is returned for that item.
     * Not required when `versionControl=Off`.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
