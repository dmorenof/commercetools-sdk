<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Payment;

enum MethodStatus: string
{
    case Active = 'Active';
    case Inactive = 'Inactive';
}
