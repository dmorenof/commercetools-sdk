<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval\FlowUpdate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Approval\FlowUpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Approval\FlowUpdateAction::class;
}
