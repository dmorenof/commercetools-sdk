<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit\PagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\BusinessUnit> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\BusinessUnit::class;
}
