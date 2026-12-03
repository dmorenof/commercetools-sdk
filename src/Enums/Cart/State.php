<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Cart;

enum State: string
{
    case Active = 'Active';
    case Frozen = 'Frozen';
    case Merged = 'Merged';
    case Ordered = 'Ordered';
}
