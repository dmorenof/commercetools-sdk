<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey\McpServers\Types;

final class ByMcpServerType extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'majorVersion' => 'majorVersion',
        ],
        'header' => [],
    ];

    public ?string $majorVersion;
}
