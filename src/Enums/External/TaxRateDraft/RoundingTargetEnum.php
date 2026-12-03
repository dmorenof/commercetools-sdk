<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\External\TaxRateDraft;

enum RoundingTargetEnum: string
{
    case Net = 'Net';
    case Tax = 'Tax';
}
