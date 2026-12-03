<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Cart\Discount;

enum StackingModeEnum: string
{
    case Stacking = 'Stacking';
    case StopAfterThisDiscount = 'StopAfterThisDiscount';
}
