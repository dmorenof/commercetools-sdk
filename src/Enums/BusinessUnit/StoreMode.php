<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\BusinessUnit;

enum StoreMode: string
{
    case Explicit = 'Explicit';
    case FromParent = 'FromParent';
}
