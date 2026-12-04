<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Products\KeyProductKey;

final class ProductTailoring extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'productKey',
        'projectKey',
        'storeKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'productKey' => 'productKey',
            'projectKey' => 'projectKey',
            'storeKey' => 'storeKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $productKey;
    public string $projectKey;
    public string $storeKey;
}
