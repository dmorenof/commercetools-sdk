<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Quote\RequestPagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Quote\Request> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Quote\Request::class;
}
