<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey\ProductProjections;

final class Suggest extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            '/searchKeywords\\.[a-z]{2}(-[A-Z]{2})?/' => 'SearchKeywordsAZ2AZ2',
            'fuzzy' => 'fuzzy',
            'limit' => 'limit',
            'staged' => 'staged',
        ],
        'header' => [],
    ];

    protected const array PROPERTY_MAP = [
        '/searchKeywords\\.[a-z]{2}(-[A-Z]{2})?/' => 'SearchKeywordsAZ2AZ2',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'SearchKeywordsAZ2AZ2' => '/searchKeywords\\.[a-z]{2}(-[A-Z]{2})?/',
    ];

    protected const array VALIDATION = [
        'SearchKeywordsAZ2AZ2' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'limit' => [
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    /** @var list<string>|null */
    public ?array $SearchKeywordsAZ2AZ2;
    public ?bool $fuzzy;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?bool $staged;
}
