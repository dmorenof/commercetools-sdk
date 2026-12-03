<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Extension\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Extension\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Extension\UpdateAction::class;
}
