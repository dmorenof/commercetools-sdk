<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetSearchKeywordsAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'searchKeywords',
    ];

    public \CommercetoolsSDK\DTOs\Search\Keywords $searchKeywords;
    /**
     * Whether only the staged `searchKeywords` is updated. If `false`, both the current and staged `searchKeywords` are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
