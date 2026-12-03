<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class Reference extends \CommercetoolsSDK\DTOs\Reference
{
    public const array REQUIRED_FIELDS = [
        'id',
        'typeId',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\InventoryEntry $obj;
}
