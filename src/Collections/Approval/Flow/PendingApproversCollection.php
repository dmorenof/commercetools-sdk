<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval\Flow;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Rule\Approver> */
final class PendingApproversCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Rule\Approver::class;
}
