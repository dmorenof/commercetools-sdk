<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class LineItemDistributionChannelSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'lineItemId',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Channel\Reference $distributionChannel;
    /**
     * Unique identifier of the [Line Item](ctp:api:type:LineItem).
     */
    public string $lineItemId;
    /**
     * User-defined identifier of the LineItem. Unique among LineItems in the Order.
     */
    public string $lineItemKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
