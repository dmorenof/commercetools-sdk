<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\RecurringOrder\FailedMessage;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\RecurringOrder\FailureError> */
final class ErrorsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\RecurringOrder\FailureError::class;
}
