<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DeleteParams\ByProjectKey\InStore\KeyStoreKey;

final class Me extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'version',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'version' => 'version',
        ],
        'header' => [],
    ];

    public int $version;
}
