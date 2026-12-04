<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Base;

/**
 * Base representation of an Event containing common fields to all [Event Types](#eventtype).
 */
final class Event extends \SDKGenerator\Runtime\DTO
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
     * Date and time (UTC) the Event was generated.
     * Format: date-time
     */
    public string $createdAt;
    /**
     * An object containing details related to the Event.
     */
    public \CommercetoolsSDK\DTOs\Base\Event\DataDTO $data;
    /**
     * Unique identifier of the Event.
     */
    public string $id;
    public \CommercetoolsSDK\Enums\Base\Event\NotificationTypeEnum $notificationType;
    public \CommercetoolsSDK\Enums\Event\SubscriptionResourceTypeId $resourceType;
    public \CommercetoolsSDK\Enums\Event\Type $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'notificationType' => is_string($value) ? $this->notificationType = \CommercetoolsSDK\Enums\Base\Event\NotificationTypeEnum::from($value) : parent::assignMember($name, $value),
            'resourceType' => is_string($value) ? $this->resourceType = \CommercetoolsSDK\Enums\Event\SubscriptionResourceTypeId::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Event\Type::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
