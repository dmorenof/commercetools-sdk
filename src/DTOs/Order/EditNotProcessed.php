<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditNotProcessed extends \CommercetoolsSDK\DTOs\Order\EditResult
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;
}
