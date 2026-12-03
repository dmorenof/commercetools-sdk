<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Cart;

enum FreezeStrategyEnum: string
{
    case HardFreeze = 'HardFreeze';
    case SoftFreeze = 'SoftFreeze';
}
