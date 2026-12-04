<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PathParams\ByProjectKey\McpServers\Types;

final class ByMcpServerType extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'mcpServerType',
        'projectKey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [
            'mcpServerType' => 'mcpServerType',
            'projectKey' => 'projectKey',
        ],
        'query' => [],
        'header' => [],
    ];

    public string $mcpServerType;
    public string $projectKey;
}
