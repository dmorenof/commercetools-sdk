<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchOrExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'or_',
    ];

    protected const array PROPERTY_MAP = [
        'or' => 'or_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'or_' => 'or',
    ];

    public \CommercetoolsSDK\Collections\Order\SearchAndExpression\AndCollection $or_;
}
