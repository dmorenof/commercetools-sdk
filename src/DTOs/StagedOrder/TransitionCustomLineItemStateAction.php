<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class TransitionCustomLineItemStateAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'fromState',
        'quantity',
        'toState',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Date and time (UTC) to perform the [State](ctp:api:type:State) transition.
     * Format: date-time
     */
    public string $actualTransitionDate;
    /**
     * `id` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemId;
    /**
     * `key` of the [CustomLineItem](ctp:api:type:CustomLineItem) to update. Either `customLineItemId` or `customLineItemKey` is required.
     */
    public string $customLineItemKey;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $fromState;
    /**
     * Number of Custom Line Items that should transition [State](ctp:api:type:State).
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $toState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'actualTransitionDate' => is_string($value) ? $this->actualTransitionDate = $value : parent::assignMember($name, $value),
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
