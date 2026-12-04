<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey\CartDiscounts;

final class KeyKey extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'version',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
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

    /** @var list<string>|null */
    public ?array $expand;
    public int $version;
}
