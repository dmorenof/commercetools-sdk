<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\ShippingInfoImportDraft;

enum MethodStateEnum: string
{
    case DoesNotMatchCart = 'DoesNotMatchCart';
    case MatchesCart = 'MatchesCart';
}
