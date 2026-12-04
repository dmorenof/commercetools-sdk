<?php

declare(strict_types=1);

namespace CommercetoolsSDK\HeadParams\ByProjectKey;

final class Variants extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'where',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'where' => 'where',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'where' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string> */
    public array $where;
}
