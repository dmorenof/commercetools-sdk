<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey\ShippingMethods;

final class MatchingLocation extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'country',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'country' => 'country',
            'currency' => 'currency',
            'expand' => 'expand',
            'sort' => 'sort',
            'state' => 'state',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'country' => [
            'pattern' => '^[A-Z]{2}$',
        ],
        'expand' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'sort' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public ?string $currency;
    /** @var list<string>|null */
    public ?array $expand;
    /** @var list<string>|null */
    public ?array $sort;
    public ?string $state;
}
