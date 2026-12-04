<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey\ApprovalRules;

final class ByID extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ID',
        'associateId',
        'businessUnitKey',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'ID' => 'ID',
            'associateId' => 'associateId',
            'businessUnitKey' => 'businessUnitKey',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $ID;
    public string $associateId;
    public string $businessUnitKey;
    public string $projectKey;
}
