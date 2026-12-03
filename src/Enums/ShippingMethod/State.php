<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\ShippingMethod;

enum State: string
{
    case DoesNotMatchCart = 'DoesNotMatchCart';
    case MatchesCart = 'MatchesCart';
}
