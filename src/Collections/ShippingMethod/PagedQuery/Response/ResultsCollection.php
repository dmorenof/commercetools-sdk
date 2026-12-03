<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShippingMethod\PagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\ShippingMethod> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShippingMethod::class;
}
