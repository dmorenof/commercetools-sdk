<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class MethodReference extends \CommercetoolsSDK\DTOs\Reference
{
    public const array REQUIRED_FIELDS = [
        'id',
        'typeId',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Payment\Method $obj;
}
