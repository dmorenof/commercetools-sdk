<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Subscription\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Subscription\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Subscription\UpdateAction::class;
}
