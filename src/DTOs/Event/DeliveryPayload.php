<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Event;

final class DeliveryPayload extends \CommercetoolsSDK\DTOs\Subscription\Notification
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'data',
        'id',
        'notificationType',
        'resourceType',
        'type',
    ];

    /**
     * Date and time (UTC) the resource was initially created.
     * Format: date-time
     */
    public string $createdAt;
    /**
     * The data describing the event that has taken place.
     */
    public \CommercetoolsSDK\DTOs\Event\DeliveryPayload\DataDTO $data;
    /**
     * Unique identifier of the Event.
     */
    public string $id;
    /**
     * The type of resource targeted by the Event.
     */
    public string $resourceType;
    public \CommercetoolsSDK\Enums\Event\Type $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'resourceType' => is_string($value) ? $this->resourceType = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Event\Type::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
