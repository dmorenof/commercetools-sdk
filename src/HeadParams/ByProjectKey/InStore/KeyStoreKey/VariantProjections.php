<?php

declare(strict_types=1);

namespace CommercetoolsSDK\HeadParams\ByProjectKey\InStore\KeyStoreKey;

final class VariantProjections extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'filter[attributes]' => 'filterAttributes',
            'localeProjection' => 'localeProjection',
            'priceChannel' => 'priceChannel',
            'priceCountry' => 'priceCountry',
            'priceCurrency' => 'priceCurrency',
            'priceCustomerGroup' => 'priceCustomerGroup',
            'staged' => 'staged',
            'where' => 'where',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        'filter[attributes]' => 'filterAttributes',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'filterAttributes' => 'filter[attributes]',
    ];

    protected const array VALIDATION = [
        'filterAttributes' => [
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
        'priceCountry' => [
            'pattern' => '^[A-Z]{2}$',
        ],
        'priceCurrency' => [
            'pattern' => '^[A-Z]{3}0?$',
        ],
        'where' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $filterAttributes;
    /** @var list<string>|null */
    public ?array $localeProjection;
    public ?string $priceChannel;
    public ?string $priceCountry {
        set {
            $this->assigning('priceCountry', $value);
            $this->priceCountry = $value;
        }
    }
    public ?string $priceCurrency {
        set {
            $this->assigning('priceCurrency', $value);
            $this->priceCurrency = $value;
        }
    }
    public ?string $priceCustomerGroup;
    public ?bool $staged;
    /** @var list<string>|null */
    public ?array $where;
}
