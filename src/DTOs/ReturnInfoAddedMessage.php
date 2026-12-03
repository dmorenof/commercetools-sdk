<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ReturnInfoAddedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'returnInfo',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\ReturnInfo $returnInfo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'returnInfo' => $value instanceof \stdClass ? $this->returnInfo = new \CommercetoolsSDK\DTOs\ReturnInfo($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
