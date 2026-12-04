<?php

declare(strict_types=1);

namespace CommercetoolsSDK\HeadParams\ByProjectKey\ShippingMethods;

final class MatchingOrderedit extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'country',
        'orderEditId',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'country' => 'country',
            'orderEditId' => 'orderEditId',
            'state' => 'state',
        ],
        'header' => [],
    ];

    protected const array VALIDATION = [
        'country' => [
            'pattern' => '^[A-Z]{2}$',
        ],
    ];

    public string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public string $orderEditId;
    public ?string $state;
}
