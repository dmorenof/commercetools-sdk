<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Order\ImportDraft;

enum InventoryModeEnum: string
{
    case None = 'None';
    case ReserveOnCart = 'ReserveOnCart';
    case ReserveOnOrder = 'ReserveOnOrder';
    case TrackOnly = 'TrackOnly';
}
