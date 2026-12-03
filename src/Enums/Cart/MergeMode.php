<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Cart;

enum MergeMode: string
{
    case MergeWithExistingCustomerCart = 'MergeWithExistingCustomerCart';
    case UseAsNewActiveCustomerCart = 'UseAsNewActiveCustomerCart';
}
