<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Payment;

enum State: string
{
    case BalanceDue = 'BalanceDue';
    case CreditOwed = 'CreditOwed';
    case Failed = 'Failed';
    case Paid = 'Paid';
    case Pending = 'Pending';
}
