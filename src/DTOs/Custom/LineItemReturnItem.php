<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class LineItemReturnItem extends \CommercetoolsSDK\DTOs\ReturnItem
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customLineItemId',
        'id',
        'lastModifiedAt',
        'paymentState',
        'quantity',
        'shipmentState',
        'type',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of the returned [CustomLineItem](ctp:api:type:CustomLineItem).
     */
    public string $customLineItemId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
