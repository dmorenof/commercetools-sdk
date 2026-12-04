<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\Customers;

final class EmailTokenEmailToken extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'emailToken',
        'projectKey',
        'storeKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'emailToken' => 'emailToken',
            'projectKey' => 'projectKey',
            'storeKey' => 'storeKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $emailToken;
    public string $projectKey;
    public string $storeKey;
}
