<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approver\DisjunctionDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Rule\ApproverDraft> */
final class OrCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Rule\ApproverDraft::class;
}
