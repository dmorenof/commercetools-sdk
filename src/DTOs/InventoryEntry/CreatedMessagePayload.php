<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\InventoryEntry;

final class CreatedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'inventoryEntry',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\InventoryEntry $inventoryEntry;
}
