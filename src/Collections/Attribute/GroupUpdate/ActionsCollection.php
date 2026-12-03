<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Attribute\GroupUpdate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Attribute\GroupUpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\GroupUpdateAction::class;
}
