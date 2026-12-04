<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\Customers;

final class PasswordTokenPasswordToken extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'passwordToken',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'passwordToken' => 'passwordToken',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $passwordToken;
    public string $projectKey;
}
