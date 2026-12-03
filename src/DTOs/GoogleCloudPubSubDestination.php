<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class GoogleCloudPubSubDestination extends \CommercetoolsSDK\DTOs\Destination
{
    public const array REQUIRED_FIELDS = [
        'projectId',
        'topic',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * ID of the Google Cloud project that contains the Pub/Sub topic.
     */
    public string $projectId;
    /**
     * Name of the topic.
     */
    public string $topic;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'projectId' => is_string($value) ? $this->projectId = $value : parent::assignMember($name, $value),
            'topic' => is_string($value) ? $this->topic = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
