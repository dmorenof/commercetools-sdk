<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\BusinessUnits\ByBusinessUnitId\Associates;

final class ByAssociateId extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'businessUnitId',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'associateId' => 'associateId',
            'businessUnitId' => 'businessUnitId',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $associateId;
    public string $businessUnitId;
    public string $projectKey;
}
