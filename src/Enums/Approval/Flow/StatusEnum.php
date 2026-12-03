<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Approval\Flow;

enum StatusEnum: string
{
    case Approved = 'Approved';
    case Pending = 'Pending';
    case Rejected = 'Rejected';
}
