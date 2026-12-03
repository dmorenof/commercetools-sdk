<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Channel\Update;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Channel\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Channel\UpdateAction::class;
}
