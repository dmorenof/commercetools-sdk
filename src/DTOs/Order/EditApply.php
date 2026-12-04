<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

/**
 * If the `editVersion` and/or `resourceVersion` do not match the actual version, a [ConcurrentModification](ctp:api:type:ConcurrentModificationError) error will be returned.
 */
final class EditApply extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'editVersion',
        'resourceVersion',
    ];

    /**
     * Current `version` of the OrderEdit to be applied.
     * Format: int64
     */
    public int $editVersion;
    /**
     * Current `version` of the [Order](ctp:api:type:Order) to which the OrderEdit is applied.
     * Format: int64
     */
    public int $resourceVersion;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'editVersion' => is_int($value) ? $this->editVersion = $value : parent::assignMember($name, $value),
            'resourceVersion' => is_int($value) ? $this->resourceVersion = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
