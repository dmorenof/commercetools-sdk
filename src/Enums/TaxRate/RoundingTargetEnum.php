<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\TaxRate;

enum RoundingTargetEnum: string
{
    case Net = 'Net';
    case Tax = 'Tax';
}
