<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Division;

enum RuleModeEnum: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
