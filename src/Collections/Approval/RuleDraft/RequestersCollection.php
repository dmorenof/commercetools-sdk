<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval\RuleDraft;

/** @extends \SDKGenerator\Runtime\TypedArray<\CommercetoolsSDK\DTOs\Rule\RequesterDraft> */
final class RequestersCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Rule\RequesterDraft::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}
