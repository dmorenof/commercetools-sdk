<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order\PagedSearch\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Hit> */
final class HitsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Hit::class;
}
