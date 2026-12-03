<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Cart\DiscountValueFixed;

enum ApplicationModeEnum: string
{
    case EvenDistribution = 'EvenDistribution';
    case IndividualApplication = 'IndividualApplication';
    case ProportionateDistribution = 'ProportionateDistribution';
}
