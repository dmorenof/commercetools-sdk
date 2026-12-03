<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Search;

enum IndexingConfigurationStatus: string
{
    case Activated = 'Activated';
    case Deactivated = 'Deactivated';
    case Indexing = 'Indexing';
}
