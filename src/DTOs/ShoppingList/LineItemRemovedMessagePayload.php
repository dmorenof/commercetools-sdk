<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShoppingList;

final class LineItemRemovedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'lineItem',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\ShoppingList\LineItem $lineItem;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItem' => $value instanceof \stdClass ? $this->lineItem = new \CommercetoolsSDK\DTOs\ShoppingList\LineItem($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
