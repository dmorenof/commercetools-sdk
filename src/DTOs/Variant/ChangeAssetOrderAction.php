<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class ChangeAssetOrderAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'assetOrder',
    ];

    /**
     * All existing Asset `id`s of the Variant in the desired new order.
     */
    public \CommercetoolsSDK\Collections\StringCollection $assetOrder;
    /**
     * Whether only the staged `assets` is updated. If `false`, both the current and staged `assets` are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetOrder' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->assetOrder = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
