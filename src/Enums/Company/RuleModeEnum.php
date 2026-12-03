<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Company;

enum RuleModeEnum: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
