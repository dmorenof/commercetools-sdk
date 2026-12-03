<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class TransitionLineItemStateAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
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
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $fromState;
    /**
     * `id` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemId;
    /**
     * `key` of the [LineItem](ctp:api:type:LineItem) to update. Either `lineItemId` or `lineItemKey` is required.
     */
    public string $lineItemKey;
    /**
     * Quantity of Line Items that should transition [State](ctp:api:type:State).
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $toState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'actualTransitionDate' => is_string($value) ? $this->actualTransitionDate = $value : parent::assignMember($name, $value),
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
