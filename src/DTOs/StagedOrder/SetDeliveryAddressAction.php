<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetDeliveryAddressAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Base\Address $address;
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

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => $value instanceof \stdClass ? $this->address = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'deliveryId' => is_string($value) ? $this->deliveryId = $value : parent::assignMember($name, $value),
            'deliveryKey' => is_string($value) ? $this->deliveryKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
