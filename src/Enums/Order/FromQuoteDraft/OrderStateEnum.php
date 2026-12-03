<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Order\FromQuoteDraft;

enum OrderStateEnum: string
{
    case Cancelled = 'Cancelled';
    case Complete = 'Complete';
    case Confirmed = 'Confirmed';
    case Open = 'Open';
}
