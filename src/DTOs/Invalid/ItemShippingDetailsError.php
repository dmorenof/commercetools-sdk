<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Invalid;

final class ItemShippingDetailsError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'itemId',
        'message',
        'subject',
    ];

    /**
     * Unique identifier of the Line Item or Custom Line Item.
     */
    public string $itemId;
    /**
     * `"LineItem"` or `"CustomLineItem"`
     */
    public string $subject;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'itemId' => is_string($value) ? $this->itemId = $value : parent::assignMember($name, $value),
            'subject' => is_string($value) ? $this->subject = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
