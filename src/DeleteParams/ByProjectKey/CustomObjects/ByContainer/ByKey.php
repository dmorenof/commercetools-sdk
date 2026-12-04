<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DeleteParams\ByProjectKey\CustomObjects\ByContainer;

final class ByKey extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'dataErasure' => 'dataErasure',
            'expand' => 'expand',
            'version' => 'version',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'expand' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public ?bool $dataErasure;
    /** @var list<string>|null */
    public ?array $expand;
    public ?int $version;
}
