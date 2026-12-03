<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\My;

enum QuoteState: string
{
    case Accepted = 'Accepted';
    case Declined = 'Declined';
}
