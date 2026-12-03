<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Customer;

enum IndexingStatus: string
{
    case Failed = 'Failed';
    case Indexing = 'Indexing';
    case Ready = 'Ready';
    case Scheduled = 'Scheduled';
}
