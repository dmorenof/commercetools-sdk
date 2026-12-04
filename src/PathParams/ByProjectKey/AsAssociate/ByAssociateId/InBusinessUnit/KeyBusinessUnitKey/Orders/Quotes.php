<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\Orders;

final class Quotes extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'businessUnitKey',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'associateId' => 'associateId',
            'businessUnitKey' => 'businessUnitKey',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $associateId;
    public string $businessUnitKey;
    public string $projectKey;
}
