<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Import;

/**
 * The `data` of the [Import Operation Rejected Event](ctp:api:type:ImportOperationRejectedEvent).
 */
final class OperationRejectedEventData extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
    ];

    /**
     * The `id` of the Import Operation with the `rejected` state.
     */
    public string $id;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
