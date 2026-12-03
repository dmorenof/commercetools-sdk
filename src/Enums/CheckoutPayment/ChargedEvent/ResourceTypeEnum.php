<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\CheckoutPayment\ChargedEvent;

enum ResourceTypeEnum: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
