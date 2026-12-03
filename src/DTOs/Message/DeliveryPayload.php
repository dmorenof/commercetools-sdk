<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Message;

final class DeliveryPayload extends \CommercetoolsSDK\DTOs\Delivery\Payload
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'notificationType',
        'projectKey',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'version',
    ];

    /**
     * Date and time (UTC) the message was generated.
     * Format: date-time
     */
    public string $createdAt;
    /**
     * Unique ID of the message.
     */
    public string $id;
    /**
     * Date and time (UTC) the message was last modified. This always matches the value of `createdAt`.
     * Format: date-time
     */
    public string $lastModifiedAt;
    public \CommercetoolsSDK\DTOs\PayloadNotIncluded $payloadNotIncluded;
    /**
     * Version of the resource on which the change or action was performed.
     * Format: int64
     */
    public int $resourceVersion;
    /**
     * Used to ensure all messages of the resource are processed in correct order.
     * The `sequenceNumber` of the next message of the resource is a successor of the `sequenceNumber` of the current message.
     * Format: int64
     */
    public int $sequenceNumber;
    /**
     * Version of the message. This is always `1`.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'lastModifiedAt' => is_string($value) ? $this->lastModifiedAt = $value : parent::assignMember($name, $value),
            'payloadNotIncluded' => $value instanceof \stdClass ? $this->payloadNotIncluded = new \CommercetoolsSDK\DTOs\PayloadNotIncluded($value) : parent::assignMember($name, $value),
            'resourceVersion' => is_int($value) ? $this->resourceVersion = $value : parent::assignMember($name, $value),
            'sequenceNumber' => is_int($value) ? $this->sequenceNumber = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
