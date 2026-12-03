<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class SetAssetKeyAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'assetId',
    ];

    protected const array VALIDATION = [
        'assetKey' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * The `id` of the Asset to update.
     */
    public string $assetId;
    /**
     * Value to set. If omitted, any existing value is removed.
     */
    public string $assetKey {
        set {
            $this->assigning('assetKey', $value);
            $this->assetKey = $value;
        }
    }
    /**
     * Whether only the staged Asset is updated. If `false`, both the current and staged Asset is updated.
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
