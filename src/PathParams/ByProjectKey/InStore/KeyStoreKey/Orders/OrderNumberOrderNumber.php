<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Orders;

final class OrderNumberOrderNumber extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'orderNumber',
        'projectKey',
        'storeKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'orderNumber' => 'orderNumber',
            'projectKey' => 'projectKey',
            'storeKey' => 'storeKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $orderNumber;
    public string $projectKey;
    public string $storeKey;
}
