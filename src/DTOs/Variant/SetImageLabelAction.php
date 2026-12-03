<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class SetImageLabelAction extends \CommercetoolsSDK\DTOs\Variant\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'imageUrl',
    ];

    /**
     * The URL of the image to set the label.
     */
    public string $imageUrl;
    /**
     * Value to set. If omitted, any existing value is removed.
     */
    public string $label;
    /**
     * If `true`, only the staged image is updated. If `false`, both the current and staged image is updated.
     */
    public bool $staged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'imageUrl' => is_string($value) ? $this->imageUrl = $value : parent::assignMember($name, $value),
            'label' => is_string($value) ? $this->label = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
