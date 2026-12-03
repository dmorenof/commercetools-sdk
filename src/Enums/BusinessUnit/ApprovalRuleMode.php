<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\BusinessUnit;

enum ApprovalRuleMode: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
