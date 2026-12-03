<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\TermFacetResult;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Facet\Term> */
final class TermsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Facet\Term::class;
}
