<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction::class;
}
