<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Division;

enum AssociateModeEnum: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
