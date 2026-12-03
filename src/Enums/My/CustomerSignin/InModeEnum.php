<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\My\CustomerSignin;

enum InModeEnum: string
{
    case MergeWithExistingCustomerCart = 'MergeWithExistingCustomerCart';
    case UseAsNewActiveCustomerCart = 'UseAsNewActiveCustomerCart';
}
