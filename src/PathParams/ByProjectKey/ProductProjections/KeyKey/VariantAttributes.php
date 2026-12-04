<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\KeyKey;

final class VariantAttributes extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'key',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'key' => 'key',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $key;
    public string $projectKey;
}
