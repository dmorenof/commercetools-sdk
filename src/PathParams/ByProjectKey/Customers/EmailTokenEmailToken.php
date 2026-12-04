<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\Customers;

final class EmailTokenEmailToken extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'emailToken',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'emailToken' => 'emailToken',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $emailToken;
    public string $projectKey;
}
