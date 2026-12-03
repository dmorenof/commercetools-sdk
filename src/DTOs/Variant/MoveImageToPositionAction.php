<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class MoveImageToPositionAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'imageUrl',
        'position',
    ];

    /**
     * The URL of the image to update.
     */
    public string $imageUrl;
    /**
     * Position in `images` where the image should be moved. Must be between `0` and the total number of images minus `1`.
     * Format: int64
     */
    public int $position;
    /**
     * If `true`, only the staged `images` is updated. If `false`, both the current and staged `images` is updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'imageUrl' => is_string($value) ? $this->imageUrl = $value : parent::assignMember($name, $value),
            'position' => is_int($value) ? $this->position = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
