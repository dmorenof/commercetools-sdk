<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CustomLineItemRemovedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customLineItem',
        'customLineItemId',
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

    public \CommercetoolsSDK\DTOs\Custom\LineItem $customLineItem;
    /**
     * Unique identifier of the [Custom Line Item](ctp:api:type:CustomLineItem).
     */
    public string $customLineItemId;
    /**
     * User-defined unique identifier of the [Custom Line Item](ctp:api:type:CustomLineItem).
     */
    public string $customLineItemKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItem' => $value instanceof \stdClass ? $this->customLineItem = new \CommercetoolsSDK\DTOs\Custom\LineItem($value) : parent::assignMember($name, $value),
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
