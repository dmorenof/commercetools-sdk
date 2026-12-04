<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\ProductProjections\ByID;

final class VariantAttributes extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'ID',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'ID' => 'ID',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $ID;
    public string $projectKey;
}
