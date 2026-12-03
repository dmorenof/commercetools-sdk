<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Customer\GroupAssignment> */
final class GroupAssignmentsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Customer\GroupAssignment::class;
}
