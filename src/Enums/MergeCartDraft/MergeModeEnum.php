<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\MergeCartDraft;

enum MergeModeEnum: string
{
    case MergeWithExistingCustomerCart = 'MergeWithExistingCustomerCart';
    case UseAsNewActiveCustomerCart = 'UseAsNewActiveCustomerCart';
}
