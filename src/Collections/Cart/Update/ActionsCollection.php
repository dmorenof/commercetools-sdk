<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Cart\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Cart\UpdateAction::class;
}
