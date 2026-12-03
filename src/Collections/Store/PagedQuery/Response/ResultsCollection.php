<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Store\PagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Store> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Store::class;
}
