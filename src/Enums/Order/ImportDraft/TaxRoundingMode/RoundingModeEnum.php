<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Order\ImportDraft\TaxRoundingMode;

enum RoundingModeEnum: string
{
    case HalfDown = 'HalfDown';
    case HalfEven = 'HalfEven';
    case HalfUp = 'HalfUp';
}
