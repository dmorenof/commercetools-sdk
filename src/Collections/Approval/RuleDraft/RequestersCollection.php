<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval\RuleDraft;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CommercetoolsSDK\DTOs\Rule\RequesterDraft> */
final class RequestersCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Rule\RequesterDraft::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}
