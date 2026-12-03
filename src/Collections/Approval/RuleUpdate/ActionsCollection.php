<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval\RuleUpdate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Approval\RuleUpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Approval\RuleUpdateAction::class;
}
