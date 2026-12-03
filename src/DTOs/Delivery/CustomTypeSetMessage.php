<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Delivery;

final class CustomTypeSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customFields',
        'deliveryId',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Custom\Fields $customFields;
    /**
     * Unique identifier of the [Delivery](ctp:api:type:Delivery).
     */
    public string $deliveryId;
    /**
     * `id` of the previous [Custom Type](ctp:api:type:Type). Absent if there was no previous Custom Type present.
     */
    public string $previousTypeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customFields' => $value instanceof \stdClass ? $this->customFields = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'deliveryId' => is_string($value) ? $this->deliveryId = $value : parent::assignMember($name, $value),
            'previousTypeId' => is_string($value) ? $this->previousTypeId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
