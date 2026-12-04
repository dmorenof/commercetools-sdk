<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey\Orders;

final class OrderNumberOrderNumber extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'version',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'dataErasure' => 'dataErasure',
            'expand' => 'expand',
            'version' => 'version',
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

    public ?bool $dataErasure;
    /** @var list<string>|null */
    public ?array $expand;
    public int $version;
}
