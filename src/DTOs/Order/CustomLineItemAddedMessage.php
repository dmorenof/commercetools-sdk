<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CustomLineItemAddedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customLineItem',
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

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItem' => $value instanceof \stdClass ? $this->customLineItem = new \CommercetoolsSDK\DTOs\Custom\LineItem($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
