<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetDeliveryAddressCustomTypeAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of an existing [Delivery](ctp:api:type:Delivery).
     *
     * Either `deliveryId` or `deliveryKey` must be provided.
     */
    public string $deliveryId;
    /**
     * `key` of an existing [Delivery](ctp:api:type:Delivery).
     *
     * Either `deliveryId` or `deliveryKey` must be provided.
     */
    public string $deliveryKey;
    public \CommercetoolsSDK\DTOs\Field\Container $fields;
    public \CommercetoolsSDK\DTOs\Type\ResourceIdentifier $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deliveryId' => is_string($value) ? $this->deliveryId = $value : parent::assignMember($name, $value),
            'deliveryKey' => is_string($value) ? $this->deliveryKey = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Type\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
