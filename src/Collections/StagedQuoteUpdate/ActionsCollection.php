<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\StagedQuoteUpdate;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\StagedQuoteUpdateAction> */
final class ActionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\StagedQuoteUpdateAction::class;
}
