<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\My\PaymentPagedQuery\Response;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\My\Payment> */
final class ResultsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\My\Payment::class;
}
