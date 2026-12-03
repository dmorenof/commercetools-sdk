<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Quote;

enum State: string
{
    case Accepted = 'Accepted';
    case Declined = 'Declined';
    case DeclinedForRenegotiation = 'DeclinedForRenegotiation';
    case Pending = 'Pending';
    case RenegotiationAddressed = 'RenegotiationAddressed';
    case Withdrawn = 'Withdrawn';
}
