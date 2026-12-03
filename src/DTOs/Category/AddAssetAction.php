<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Category;

final class AddAssetAction extends \CommercetoolsSDK\DTOs\Category\UpdateAction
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

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Asset\Draft $asset;
    /**
     * Position in the array at which the Asset should be put. When specified, the value must be between `0` and the total number of Assets minus `1`.
     * Format: int32
     */
    public int $position {
        set {
            $this->assigning('position', $value);
            $this->position = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'asset' => $value instanceof \stdClass ? $this->asset = new \CommercetoolsSDK\DTOs\Asset\Draft($value) : parent::assignMember($name, $value),
            'position' => is_int($value) ? $this->position = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
