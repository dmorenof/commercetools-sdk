<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId;

final class BusinessUnits extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateId',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'associateId' => 'associateId',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $associateId;
    public string $projectKey;
}
