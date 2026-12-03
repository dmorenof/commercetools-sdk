<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CustomLineItemAddedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'customLineItem',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Custom\LineItem $customLineItem;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItem' => $value instanceof \stdClass ? $this->customLineItem = new \CommercetoolsSDK\DTOs\Custom\LineItem($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
