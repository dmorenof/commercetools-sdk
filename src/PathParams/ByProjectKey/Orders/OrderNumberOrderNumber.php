<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\Orders;

final class OrderNumberOrderNumber extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'orderNumber',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'orderNumber' => 'orderNumber',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $orderNumber;
    public string $projectKey;
}
