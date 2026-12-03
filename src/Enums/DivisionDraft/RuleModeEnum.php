<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\DivisionDraft;

enum RuleModeEnum: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
