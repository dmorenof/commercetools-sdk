<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\LineItem;

final class ReturnItem extends \CommercetoolsSDK\DTOs\ReturnItem
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'lineItemId',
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
     * `id` of the returned [LineItem](ctp:api:type:LineItem).
     */
    public string $lineItemId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
