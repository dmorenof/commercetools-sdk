<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class AbsoluteAllocation extends \CommercetoolsSDK\DTOs\Allocation
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\HighPrecisionMoney $amount;
}
