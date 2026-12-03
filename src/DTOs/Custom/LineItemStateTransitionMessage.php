<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class LineItemStateTransitionMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customLineItemId',
        'fromState',
        'id',
        'lastModifiedAt',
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

    /**
     * Unique identifier of the [Custom Line Item](ctp:api:type:CustomLineItem).
     */
    public string $customLineItemId;
    /**
     * User-defined unique identifier of the [Custom Line Item](ctp:api:type:CustomLineItem).
     */
    public string $customLineItemKey;
    public \CommercetoolsSDK\DTOs\State\Reference $fromState;
    /**
     * Number of [Custom Line Items](ctp:api:type:CustomLineItem) for which the [State](ctp:api:type:State) was transitioned.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\State\Reference $toState;
    /**
     * Date and time (UTC) the transition of the [Custom Line Item](ctp:api:type:CustomLineItem) [State](ctp:api:type:State) was performed.
     * Format: date-time
     */
    public string $transitionDate;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'transitionDate' => is_string($value) ? $this->transitionDate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
