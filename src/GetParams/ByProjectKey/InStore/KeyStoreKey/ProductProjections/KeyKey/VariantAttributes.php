<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey\InStore\KeyStoreKey\ProductProjections\KeyKey;

final class VariantAttributes extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'filterAttributes',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'filter[attributes]' => 'filterAttributes',
            'filter[supplyChannels]' => 'filterSupplyChannels',
            'localeProjection' => 'localeProjection',
            'staged' => 'staged',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        'filter[attributes]' => 'filterAttributes',
        'filter[supplyChannels]' => 'filterSupplyChannels',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'filterAttributes' => 'filter[attributes]',
        'filterSupplyChannels' => 'filter[supplyChannels]',
    ];

    protected const array VALIDATION = [
        'filterAttributes' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'filterSupplyChannels' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'localeProjection' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string> */
    public array $filterAttributes;
    /** @var list<string>|null */
    public ?array $filterSupplyChannels;
    /** @var list<string>|null */
    public ?array $localeProjection;
    public ?bool $staged;
}
