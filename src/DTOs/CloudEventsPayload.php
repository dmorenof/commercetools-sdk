<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * The [CloudEventsFormat](ctp:api:type:CloudEventsFormat) represents event data in a way that conforms to a common specification. The payload can be found inside the `data` field.
 */
final class CloudEventsPayload extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
        'id',
        'source',
        'specversion',
        'subject',
        'time',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Delivery\Payload $data;
    /**
     * The URI from which the message can be retrieved if messages are [enabled](/api/projects/messages#enable-querying-messages-via-the-api). Only set for [MessageSubscriptions](ctp:api:type:MessageSubscription).
     */
    public string $dataref;
    /**
     * Unique identifier of the event.
     */
    public string $id;
    /**
     * Corresponds to the `sequenceNumber` of a [MessageSubscription](ctp:api:type:MessageSubscription). Can be used to process messages in the correct order.
     */
    public string $sequence;
    /**
     * `"Integer"`
     */
    public string $sequencetype;
    /**
     * The default REST URI of the [ReferenceTypeId](ctp:api:type:ReferenceTypeId) that triggered this event, including the project key.
     */
    public string $source;
    /**
     * The version of the [CloudEvents](https://github.com/cloudevents/spec/blob/v1.0.2/cloudevents/spec.md) specification which the event uses.
     */
    public string $specversion;
    /**
     * Unique identifier of the resource that triggered the event.
     */
    public string $subject;
    /**
     * Corresponds to the `lastModifiedAt` of the resource at the time the event was triggered.
     * Format: date-time
     */
    public string $time;
    /**
     * The `type` is namespaced with `com.commercetools`, followed by the [ReferenceTypeId](ctp:api:type:ReferenceTypeId), the type of Subscription (either `message` or `change`), and the message or change type.
     * For example, `com.commercetools.product.message.ProductPublished` or `com.commercetools.order.change.ResourceCreated`.
     */
    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'dataref' => is_string($value) ? $this->dataref = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'sequence' => is_string($value) ? $this->sequence = $value : parent::assignMember($name, $value),
            'sequencetype' => is_string($value) ? $this->sequencetype = $value : parent::assignMember($name, $value),
            'source' => is_string($value) ? $this->source = $value : parent::assignMember($name, $value),
            'specversion' => is_string($value) ? $this->specversion = $value : parent::assignMember($name, $value),
            'subject' => is_string($value) ? $this->subject = $value : parent::assignMember($name, $value),
            'time' => is_string($value) ? $this->time = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
