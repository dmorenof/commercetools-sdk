<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

class Message extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    public \CommercetoolsSDK\DTOs\Reference $resource;
    public \CommercetoolsSDK\DTOs\UserProvidedIdentifiers $resourceUserProvidedIdentifiers;
    /**
     * Version of the resource on which the change or action was performed.
     * Format: int64
     */
    public int $resourceVersion;
    /**
     * Message number in relation to other Messages for a given resource. The `sequenceNumber` of the next Message for the resource is the successor of the `sequenceNumber` of the current Message. Meaning, the `sequenceNumber` of the next Message equals the `sequenceNumber` of the current Message + 1.
     * `sequenceNumber` can be used to ensure that Messages are processed in the correct order for a particular resource.
     * Format: int64
     */
    public int $sequenceNumber;
    /**
     * [Message Type](/api/projects/messages#message-types) of the Message.
     */
    public string $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'resourceUserProvidedIdentifiers' => $value instanceof \stdClass ? $this->resourceUserProvidedIdentifiers = new \CommercetoolsSDK\DTOs\UserProvidedIdentifiers($value) : parent::assignMember($name, $value),
            'resourceVersion' => is_int($value) ? $this->resourceVersion = $value : parent::assignMember($name, $value),
            'sequenceNumber' => is_int($value) ? $this->sequenceNumber = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
