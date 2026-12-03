<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class RemoveCustomLineItemAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemId;
    /**
     * `key` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
