<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Import;

/**
 * Generated when an [Import Container](ctp:import:type:ImportContainer) is deleted.
 */
final class ContainerDeletedEvent extends \SDKGenerator\Runtime\DTO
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
    public \CommercetoolsSDK\DTOs\Import\ContainerDeletedEventData $data;
    /**
     * Unique identifier of the Event.
     */
    public string $id;
    public \CommercetoolsSDK\Enums\Import\ContainerDeletedEvent\NotificationTypeEnum $notificationType;
    /**
     * Resource types supported by [EventSubscriptions](ctp:api:type:EventSubscription).
     */
    public \CommercetoolsSDK\Enums\Import\ContainerDeletedEvent\ResourceTypeEnum $resourceType;
    public \CommercetoolsSDK\Enums\Event\Type $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'data' => $value instanceof \stdClass ? $this->data = new \CommercetoolsSDK\DTOs\Import\ContainerDeletedEventData($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'notificationType' => is_string($value) ? $this->notificationType = \CommercetoolsSDK\Enums\Import\ContainerDeletedEvent\NotificationTypeEnum::from($value) : parent::assignMember($name, $value),
            'resourceType' => is_string($value) ? $this->resourceType = \CommercetoolsSDK\Enums\Import\ContainerDeletedEvent\ResourceTypeEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\Event\Type::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
