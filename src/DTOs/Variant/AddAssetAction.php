<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class AddAssetAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'asset',
    ];

    protected const array VALIDATION = [
        'position' => [
            'format' => 'int32',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Asset\Draft $asset;
    /**
     * Position in `assets` where the Asset should be put. When specified, the value must be between `0` and the total number of Assets minus `1`.
     * Format: int32
     */
    public int $position {
        set {
            $this->assigning('position', $value);
            $this->position = $value;
        }
    }
    /**
     * Whether only the staged `assets` are updated. If `false`, both the current and staged `assets` are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'asset' => $value instanceof \stdClass ? $this->asset = new \CommercetoolsSDK\DTOs\Asset\Draft($value) : parent::assignMember($name, $value),
            'position' => is_int($value) ? $this->position = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
