<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\LineItem;

enum PriceMode: string
{
    case ExternalPrice = 'ExternalPrice';
    case ExternalTotal = 'ExternalTotal';
    case Platform = 'Platform';
}
