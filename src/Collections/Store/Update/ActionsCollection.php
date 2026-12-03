<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Store\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Store\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Store\UpdateAction::class;
}
