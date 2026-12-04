<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\Carts\CustomerIdCustomerId;

final class Merge extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customerId',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'customerId' => 'customerId',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $customerId;
    public string $projectKey;
}
