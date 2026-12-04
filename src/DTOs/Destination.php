<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

class Destination extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'AzureEventGridDestination' => 'CommercetoolsSDK\\DTOs\\Azure\\EventGridDestination',
        'AzureServiceBus' => 'CommercetoolsSDK\\DTOs\\Azure\\ServiceBusDestination',
        'AzureServiceBusDestination' => 'CommercetoolsSDK\\DTOs\\Azure\\ServiceBusDestination',
        'ConfluentCloud' => 'CommercetoolsSDK\\DTOs\\ConfluentCloudDestination',
        'ConfluentCloudDestination' => 'CommercetoolsSDK\\DTOs\\ConfluentCloudDestination',
        'EventBridge' => 'CommercetoolsSDK\\DTOs\\Event\\BridgeDestination',
        'EventBridgeDestination' => 'CommercetoolsSDK\\DTOs\\Event\\BridgeDestination',
        'EventGrid' => 'CommercetoolsSDK\\DTOs\\Azure\\EventGridDestination',
        'GoogleCloudPubSub' => 'CommercetoolsSDK\\DTOs\\GoogleCloudPubSubDestination',
        'GoogleCloudPubSubDestination' => 'CommercetoolsSDK\\DTOs\\GoogleCloudPubSubDestination',
        'IronMQ' => 'CommercetoolsSDK\\DTOs\\IronMqDestination',
        'IronMqDestination' => 'CommercetoolsSDK\\DTOs\\IronMqDestination',
        'SNS' => 'CommercetoolsSDK\\DTOs\\SnsDestination',
        'SQS' => 'CommercetoolsSDK\\DTOs\\SqsDestination',
        'SnsDestination' => 'CommercetoolsSDK\\DTOs\\SnsDestination',
        'SqsDestination' => 'CommercetoolsSDK\\DTOs\\SqsDestination',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
