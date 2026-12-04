<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Staged changes on a Standalone Price.
 * To update the `value` property of a Staged Standalone Price, use the [Change Value](ctp:api:type:StandalonePriceChangeValueAction) update action.
 * To apply all staged changes to the Standalone Price, use the [Apply Staged Changes](ctp:api:type:StandalonePriceApplyStagedChangesAction) update action.
 */
final class StagedStandalonePrice extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'value',
    ];

    public \CommercetoolsSDK\DTOs\Discounted\Price $discounted;
    public \CommercetoolsSDK\DTOs\TypedMoney $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discounted' => $value instanceof \stdClass ? $this->discounted = new \CommercetoolsSDK\DTOs\Discounted\Price($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
