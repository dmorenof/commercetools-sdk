<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Cart\FreezeCartAction;

enum StrategyEnum: string
{
    case HardFreeze = 'HardFreeze';
    case SoftFreeze = 'SoftFreeze';
}
