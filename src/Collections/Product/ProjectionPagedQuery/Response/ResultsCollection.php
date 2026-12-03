<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product\ProjectionPagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Product\Projection> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\Projection::class;
}
