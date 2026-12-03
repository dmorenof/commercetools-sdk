<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class LineItemAddedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'addedQuantity',
        'createdAt',
        'id',
        'lastModifiedAt',
        'lineItem',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Quantity of [Line Items](ctp:api:type:LineItem) that were added to the [Order](ctp:api:type:Order).
     * Format: int64
     */
    public int $addedQuantity;
    public \CommercetoolsSDK\DTOs\LineItem $lineItem;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedQuantity' => is_int($value) ? $this->addedQuantity = $value : parent::assignMember($name, $value),
            'lineItem' => $value instanceof \stdClass ? $this->lineItem = new \CommercetoolsSDK\DTOs\LineItem($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
