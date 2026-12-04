<?php

declare(strict_types=1);

namespace CommercetoolsSDK\HeadParams\ByProjectKey\ShippingMethods;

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
            'state' => 'state',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'country' => [
            'pattern' => '^[A-Z]{2}$',
        ],
    ];

    public string $cartId;
    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public ?string $state;
}
