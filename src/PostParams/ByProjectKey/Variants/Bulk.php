<?php

declare(strict_types=1);

namespace CommercetoolsSDK\PostParams\ByProjectKey\Variants;

final class Bulk extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'body',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'versionControl' => 'versionControl',
        ],
        'header' => [],
    ];

    public const bool OPERATION_BODY = true;

    public ?\CommercetoolsSDK\Enums\ByProjectKey\Variants\Bulk\Post\Query\VersionControlEnum $versionControl;
    public \CommercetoolsSDK\DTOs\Variant\BulkUpdate $body;
}
