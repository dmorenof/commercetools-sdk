<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\BusinessUnits;

final class ByID extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ID',
        'associateId',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'ID' => 'ID',
            'associateId' => 'associateId',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $ID;
    public string $associateId;
    public string $projectKey;
}
