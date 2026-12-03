<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\CartsConfiguration\TaxRoundingMode;

enum RoundingModeEnum: string
{
    case HalfDown = 'HalfDown';
    case HalfEven = 'HalfEven';
    case HalfUp = 'HalfUp';
}
