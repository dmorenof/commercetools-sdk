<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetLineItemRecurrenceInfoAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * `id` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemId;
    /**
     * `key` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemKey;
    public \CommercetoolsSDK\DTOs\LineItem\RecurrenceInfoDraft $recurrenceInfo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            'recurrenceInfo' => $value instanceof \stdClass ? $this->recurrenceInfo = new \CommercetoolsSDK\DTOs\LineItem\RecurrenceInfoDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
