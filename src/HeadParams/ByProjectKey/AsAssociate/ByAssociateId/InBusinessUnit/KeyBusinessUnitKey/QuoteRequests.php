<?php

declare(strict_types=1);

namespace CommercetoolsSDK\HeadParams\ByProjectKey\AsAssociate\ByAssociateId\InBusinessUnit\KeyBusinessUnitKey;

final class QuoteRequests extends \SDKGenerator\Runtime\DTO
{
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

    /** @var list<string>|null */
    public ?array $where;
}
