<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approver\Conjunction;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Approver\Disjunction> */
final class AndCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Approver\Disjunction::class;
}
