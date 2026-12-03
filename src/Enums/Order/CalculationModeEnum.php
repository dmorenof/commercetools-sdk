<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Order;

enum CalculationModeEnum: string
{
    case LineItemLevel = 'LineItemLevel';
    case UnitPriceLevel = 'UnitPriceLevel';
}
