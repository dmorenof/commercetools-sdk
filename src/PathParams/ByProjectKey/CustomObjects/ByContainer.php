<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects;

final class ByContainer extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'container',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'container' => 'container',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $container;
    public string $projectKey;
}
