<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\InStore\KeyStoreKey\ShippingMethods;

final class MatchingCart extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'projectKey',
        'storeKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'projectKey' => 'projectKey',
            'storeKey' => 'storeKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $projectKey;
    public string $storeKey;
}
