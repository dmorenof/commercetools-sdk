<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Delivery;

final class CustomTypeRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'deliveryId',
        'type',
    ];

    /**
     * Unique identifier of the [Delivery](ctp:api:type:Delivery).
     */
    public string $deliveryId;
    /**
     * `id` of the [Custom Type](ctp:api:type:Type) that was removed. Absent if there was no previous Custom Type present.
     */
    public string $previousTypeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deliveryId' => is_string($value) ? $this->deliveryId = $value : parent::assignMember($name, $value),
            'previousTypeId' => is_string($value) ? $this->previousTypeId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
