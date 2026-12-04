<?php

declare(strict_types=1);

namespace CommercetoolsSDK\HeadParams\ByProjectKey\InStore\KeyStoreKey\ShippingMethods;

final class MatchingCart extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cartId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'cartId' => 'cartId',
        ],
        'header' => [],
    ];

    public string $cartId;
}
