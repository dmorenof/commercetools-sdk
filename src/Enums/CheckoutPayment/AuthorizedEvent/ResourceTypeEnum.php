<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\CheckoutPayment\AuthorizedEvent;

enum ResourceTypeEnum: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
