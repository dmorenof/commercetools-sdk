<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey\ProductSelections\KeyKey;

final class Products extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'expand' => 'expand',
            'limit' => 'limit',
            'offset' => 'offset',
            'sort' => 'sort',
            'where' => 'where',
            'withTotal' => 'withTotal',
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
        'limit' => [
            'minimum' => 0,
            'maximum' => 500,
            'format' => 'int32',
        ],
        'offset' => [
            'maximum' => 10000,
            'format' => 'int32',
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
    public ?array $expand;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $sort;
    /** @var list<string>|null */
    public ?array $where;
    public ?bool $withTotal;
}
