<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Project;

enum CatalogModelEnum: string
{
    case Classic = 'Classic';
    case InMigration = 'InMigration';
    case Modular = 'Modular';
}
