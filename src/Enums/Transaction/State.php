<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Transaction;

enum State: string
{
    case Failure = 'Failure';
    case Initial = 'Initial';
    case Pending = 'Pending';
    case Success = 'Success';
}
