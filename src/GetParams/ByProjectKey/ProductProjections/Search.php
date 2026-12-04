<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey\ProductProjections;

final class Search extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            '/text\\.[a-z]{2}(-[A-Z]{2})?/' => 'TextAZ2AZ2',
            'expand' => 'expand',
            'facet' => 'facet',
            'filter' => 'filter',
            'filter.facets' => 'filterFacets',
            'filter.query' => 'filterQuery',
            'fuzzy' => 'fuzzy',
            'fuzzyLevel' => 'fuzzyLevel',
            'limit' => 'limit',
            'localeProjection' => 'localeProjection',
            'markMatchingVariants' => 'markMatchingVariants',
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
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        '/text\\.[a-z]{2}(-[A-Z]{2})?/' => 'TextAZ2AZ2',
        'filter.facets' => 'filterFacets',
        'filter.query' => 'filterQuery',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'TextAZ2AZ2' => '/text\\.[a-z]{2}(-[A-Z]{2})?/',
        'filterFacets' => 'filter.facets',
        'filterQuery' => 'filter.query',
    ];

    protected const array VALIDATION = [
        'TextAZ2AZ2' => [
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
        'facet' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'filter' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'filterFacets' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'filterQuery' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'fuzzyLevel' => [
            'minimum' => 0,
            'maximum' => 2,
            'format' => 'int32',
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
            'minimum' => 0,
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
    ];

    /** @var list<string>|null */
    public ?array $TextAZ2AZ2;
    /** @var list<string>|null */
    public ?array $expand;
    /** @var list<string>|null */
    public ?array $facet;
    /** @var list<string>|null */
    public ?array $filter;
    /** @var list<string>|null */
    public ?array $filterFacets;
    /** @var list<string>|null */
    public ?array $filterQuery;
    public ?bool $fuzzy;
    public ?int $fuzzyLevel {
        set {
            $this->assigning('fuzzyLevel', $value);
            $this->fuzzyLevel = $value;
        }
    }
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $localeProjection;
    public ?bool $markMatchingVariants;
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
}
