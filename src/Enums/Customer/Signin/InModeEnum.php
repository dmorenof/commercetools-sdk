<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Customer\Signin;

enum InModeEnum: string
{
    case MergeWithExistingCustomerCart = 'MergeWithExistingCustomerCart';
    case UseAsNewActiveCustomerCart = 'UseAsNewActiveCustomerCart';
}
