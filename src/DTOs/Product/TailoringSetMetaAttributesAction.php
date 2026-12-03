<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringSetMetaAttributesAction extends \CommercetoolsSDK\DTOs\Product\TailoringUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaTitle;
    /**
     * Whether only the staged attributes are updated. If `false`, both the current and staged attributes are updated.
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
