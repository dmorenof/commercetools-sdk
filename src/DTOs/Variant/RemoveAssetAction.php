<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class RemoveAssetAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * The `id` of the Asset to remove.
     */
    public string $assetId;
    /**
     * The `key` of the Asset to remove.
     */
    public string $assetKey;
    /**
     * Whether only the staged Asset is removed. If `false`, both the current and staged Asset is removed.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assetId' => is_string($value) ? $this->assetId = $value : parent::assignMember($name, $value),
            'assetKey' => is_string($value) ? $this->assetKey = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
