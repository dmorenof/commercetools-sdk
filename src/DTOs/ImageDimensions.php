<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ImageDimensions extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'h',
        'w',
    ];

    protected const array VALIDATION = [
        'h' => [
            'format' => 'int32',
        ],
        'w' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Height of the image.
     * Format: int32
     */
    public int $h {
        set {
            $this->assigning('h', $value);
            $this->h = $value;
        }
    }
    /**
     * Width of the image.
     * Format: int32
     */
    public int $w {
        set {
            $this->assigning('w', $value);
            $this->w = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'h' => is_int($value) ? $this->h = $value : parent::assignMember($name, $value),
            'w' => is_int($value) ? $this->w = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
