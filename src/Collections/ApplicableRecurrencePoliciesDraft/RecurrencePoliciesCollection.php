<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ApplicableRecurrencePoliciesDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\RecurrencePolicy\ResourceIdentifier> */
final class RecurrencePoliciesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\RecurrencePolicy\ResourceIdentifier::class;
}
