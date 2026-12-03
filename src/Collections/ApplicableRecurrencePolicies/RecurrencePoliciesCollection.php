<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ApplicableRecurrencePolicies;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\RecurrencePolicy\Reference> */
final class RecurrencePoliciesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\RecurrencePolicy\Reference::class;
}
