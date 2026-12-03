<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Event;

final class BridgeDestination extends \CommercetoolsSDK\DTOs\Destination
{
    public const array REQUIRED_FIELDS = [
        'accountId',
        'region',
        'source',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * ID of the AWS account that receives the events.
     */
    public string $accountId;
    /**
     * AWS region that receives the events.
     */
    public string $region;
    /**
     * URN for the EventBridge destination.
     */
    public string $source;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accountId' => is_string($value) ? $this->accountId = $value : parent::assignMember($name, $value),
            'region' => is_string($value) ? $this->region = $value : parent::assignMember($name, $value),
            'source' => is_string($value) ? $this->source = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
