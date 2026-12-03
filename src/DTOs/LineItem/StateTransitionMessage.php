<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\LineItem;

final class StateTransitionMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'fromState',
        'id',
        'lastModifiedAt',
        'lineItemId',
        'quantity',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'toState',
        'transitionDate',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\State\Reference $fromState;
    /**
     * Unique identifier of the [Line Item](ctp:api:type:LineItem).
     */
    public string $lineItemId;
    /**
     * User-defined identifier of the LineItem. Unique among LineItems in the Order.
     */
    public string $lineItemKey;
    /**
     * Number of [Line Items](ctp:api:type:LineItem) for which the [State](ctp:api:type:State) was transitioned.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\State\Reference $toState;
    /**
     * Date and time (UTC) the transition of the [Line Item](ctp:api:type:LineItem) [State](ctp:api:type:State) was performed.
     * Format: date-time
     */
    public string $transitionDate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'transitionDate' => is_string($value) ? $this->transitionDate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
