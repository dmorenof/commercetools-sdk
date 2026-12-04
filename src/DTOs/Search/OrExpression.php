<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class OrExpression extends \SDKGenerator\Runtime\DTO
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

    public \CommercetoolsSDK\Collections\Search\AndExpression\AndCollection $or_;
}
