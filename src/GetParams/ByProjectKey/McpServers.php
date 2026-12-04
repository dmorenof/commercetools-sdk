<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey;

final class McpServers extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'limit' => 'limit',
            'offset' => 'offset',
            'sort' => 'sort',
            'withTotal' => 'withTotal',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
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
    ];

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
    public ?bool $withTotal;
}
