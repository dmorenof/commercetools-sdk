<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ProductProjections\ByID;

final class VariantAttributes extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ID',
        'projectKey',
        'storeKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'ID' => 'ID',
            'projectKey' => 'projectKey',
            'storeKey' => 'storeKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $ID;
    public string $projectKey;
    public string $storeKey;
}
