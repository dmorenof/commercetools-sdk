<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\CheckoutOrderCreationFailedEvent;

enum ResourceTypeEnum: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
