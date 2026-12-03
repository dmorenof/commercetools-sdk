<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Suggestion> */
final class ResultValueCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Suggestion::class;
}
