<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Search\Keyword> */
final class KeywordsValueCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Search\Keyword::class;
}
