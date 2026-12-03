<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Customer\GroupPagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Customer\Group> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Customer\Group::class;
}
