<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShoppingList;

final class LineItemRemovedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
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

    public \CommercetoolsSDK\DTOs\ShoppingList\LineItem $lineItem;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItem' => $value instanceof \stdClass ? $this->lineItem = new \CommercetoolsSDK\DTOs\ShoppingList\LineItem($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
