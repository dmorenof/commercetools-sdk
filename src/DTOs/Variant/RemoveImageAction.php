<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class RemoveImageAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'imageUrl',
    ];

    /**
     * The URL of the image to remove.
     */
    public string $imageUrl;
    /**
     * Whether only the staged image is removed. If `false`, both the current and staged image is removed.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'imageUrl' => is_string($value) ? $this->imageUrl = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
