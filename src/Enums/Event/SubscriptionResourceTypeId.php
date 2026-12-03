<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Event;

enum SubscriptionResourceTypeId: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
