<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Approval;

enum FlowStatus: string
{
    case Approved = 'Approved';
    case Pending = 'Pending';
    case Rejected = 'Rejected';
}
