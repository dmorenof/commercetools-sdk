<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Product;

enum CatalogModel: string
{
    case Classic = 'Classic';
    case InMigration = 'InMigration';
    case Modular = 'Modular';
}
