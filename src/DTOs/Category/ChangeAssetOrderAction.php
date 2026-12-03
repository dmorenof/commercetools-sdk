<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class ChangeAssetOrderAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'assetOrder',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * New value to set. Must contain all Asset `id`s.
     */
    public \CommercetoolsSDK\Collections\StringCollection $assetOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetOrder' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->assetOrder = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
