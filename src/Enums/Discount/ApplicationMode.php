<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Discount;

enum ApplicationMode: string
{
    case EvenDistribution = 'EvenDistribution';
    case IndividualApplication = 'IndividualApplication';
    case ProportionateDistribution = 'ProportionateDistribution';
}
