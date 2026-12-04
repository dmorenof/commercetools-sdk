<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\KeyKey\Associates;

final class ByAssociateId extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'key',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'associateId' => 'associateId',
            'key' => 'key',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $associateId;
    public string $key;
    public string $projectKey;
}
