<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Variant\BulkUpdate\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Variant\BulkUpdateResult> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Variant\BulkUpdateResult::class;
}
