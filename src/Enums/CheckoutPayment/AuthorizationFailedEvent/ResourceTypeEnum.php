<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\CheckoutPayment\AuthorizationFailedEvent;

enum ResourceTypeEnum: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
