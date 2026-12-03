<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Import\WaitForMasterVariantEvent;

enum ResourceTypeEnum: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
