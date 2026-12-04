<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Products\ByProductID;

final class ProductTailoring extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'productID',
        'projectKey',
        'storeKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'productID' => 'productID',
            'projectKey' => 'projectKey',
            'storeKey' => 'storeKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $productID;
    public string $projectKey;
    public string $storeKey;
}
