<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InBusinessUnit\KeyBusinessUnitKey\Me;

final class Customers extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'businessUnitKey',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'businessUnitKey' => 'businessUnitKey',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $businessUnitKey;
    public string $projectKey;
}
