<?php

declare(strict_types=1);

namespace CommercetoolsSDK\GetParams\ByProjectKey\ShippingMethods;

final class MatchingCartLocation extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'cartId',
        'country',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'cartId' => 'cartId',
            'country' => 'country',
            'expand' => 'expand',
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
    ];

    public string $cartId;
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $expand;
    public ?string $state;
}
