<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Transaction;

enum Type: string
{
    case Authorization = 'Authorization';
    case CancelAuthorization = 'CancelAuthorization';
    case Charge = 'Charge';
    case Chargeback = 'Chargeback';
    case Refund = 'Refund';
}
