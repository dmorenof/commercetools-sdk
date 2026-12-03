<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class AddExternalImageAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'image',
    ];

    public \CommercetoolsSDK\DTOs\Image $image;
    /**
     * Whether only the staged `images` is updated. If `false`, both the current and staged `images` are updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'image' => $value instanceof \stdClass ? $this->image = new \CommercetoolsSDK\DTOs\Image($value) : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
