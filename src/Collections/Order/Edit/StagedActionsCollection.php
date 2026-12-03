<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order\Edit;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\StagedOrder\UpdateAction> */
final class StagedActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction::class;
}
