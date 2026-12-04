<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey;

final class ProductProjections extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            '/^var[.][a-zA-Z0-9]+$/' => 'VarAZAZ09',
            'expand' => 'expand',
            'filter[attributes]' => 'filterAttributes',
            'limit' => 'limit',
            'localeProjection' => 'localeProjection',
            'offset' => 'offset',
            'priceChannel' => 'priceChannel',
            'priceCountry' => 'priceCountry',
            'priceCurrency' => 'priceCurrency',
            'priceCustomerGroup' => 'priceCustomerGroup',
            'priceCustomerGroupAssignments' => 'priceCustomerGroupAssignments',
            'priceRecurrencePolicy' => 'priceRecurrencePolicy',
            'sort' => 'sort',
            'staged' => 'staged',
            'storeProjection' => 'storeProjection',
            'where' => 'where',
            'withTotal' => 'withTotal',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        '/^var[.][a-zA-Z0-9]+$/' => 'VarAZAZ09',
        'filter[attributes]' => 'filterAttributes',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'VarAZAZ09' => '/^var[.][a-zA-Z0-9]+$/',
        'filterAttributes' => 'filter[attributes]',
    ];

    protected const array VALIDATION = [
        'VarAZAZ09' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'expand' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'filterAttributes' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'limit' => [
            'minimum' => 0,
            'maximum' => 500,
            'format' => 'int32',
        ],
        'localeProjection' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'offset' => [
            'maximum' => 10000,
            'format' => 'int32',
        ],
        'priceCountry' => [
            'pattern' => '^[A-Z]{2}$',
        ],
        'priceCurrency' => [
            'pattern' => '^[A-Z]{3}0?$',
        ],
        'priceCustomerGroupAssignments' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'sort' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'where' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $VarAZAZ09;
    /** @var list<string>|null */
    public ?array $expand;
    /** @var list<string>|null */
    public ?array $filterAttributes;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $localeProjection;
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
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
    /** @var list<string>|null */
    public ?array $priceCustomerGroupAssignments;
    public ?string $priceRecurrencePolicy;
    /** @var list<string>|null */
    public ?array $sort;
    public ?bool $staged;
    public ?string $storeProjection;
    /** @var list<string>|null */
    public ?array $where;
    public ?bool $withTotal;
}
