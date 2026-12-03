<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Variant\BulkUpdate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Variant\UpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Variant\UpdateAction::class;
}
