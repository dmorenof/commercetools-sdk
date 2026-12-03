<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order\EditUpdate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Order\EditUpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Order\EditUpdateAction::class;
}
