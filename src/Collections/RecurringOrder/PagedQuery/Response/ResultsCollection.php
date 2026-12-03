<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\RecurringOrder\PagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\RecurringOrder> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\RecurringOrder::class;
}
