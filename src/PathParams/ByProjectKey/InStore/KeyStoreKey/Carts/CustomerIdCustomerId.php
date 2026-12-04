<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Carts;

final class CustomerIdCustomerId extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customerId',
        'projectKey',
        'storeKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'customerId' => 'customerId',
            'projectKey' => 'projectKey',
            'storeKey' => 'storeKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $customerId;
    public string $projectKey;
    public string $storeKey;
}
