<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Quote;

enum RequestState: string
{
    case Accepted = 'Accepted';
    case Cancelled = 'Cancelled';
    case Closed = 'Closed';
    case Rejected = 'Rejected';
    case Submitted = 'Submitted';
}
