<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\ShippingMethods;

final class MatchingCart extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cartId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'cartId' => 'cartId',
            'expand' => 'expand',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'expand' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public string $cartId;
    /** @var list<string>|null */
    public ?array $expand;
}
