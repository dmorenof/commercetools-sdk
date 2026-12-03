<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Payment\MethodPagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Payment\Method> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Payment\Method::class;
}
