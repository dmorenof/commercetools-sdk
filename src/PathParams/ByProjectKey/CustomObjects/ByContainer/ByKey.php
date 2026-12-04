<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\CustomObjects\ByContainer;

final class ByKey extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'container',
        'key',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'container' => 'container',
            'key' => 'key',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $container;
    public string $key;
    public string $projectKey;
}
