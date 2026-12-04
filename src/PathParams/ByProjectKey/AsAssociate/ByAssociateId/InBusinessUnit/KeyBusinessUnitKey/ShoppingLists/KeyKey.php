<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ShoppingLists;

final class KeyKey extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'businessUnitKey',
        'key',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'associateId' => 'associateId',
            'businessUnitKey' => 'businessUnitKey',
            'key' => 'key',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $associateId;
    public string $businessUnitKey;
    public string $key;
    public string $projectKey;
}
