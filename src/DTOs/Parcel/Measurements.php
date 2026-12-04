<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Parcel;

final class Measurements extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'heightInMillimeter' => [
            'format' => 'int32',
        ],
        'lengthInMillimeter' => [
            'format' => 'int32',
        ],
        'weightInGram' => [
            'format' => 'int32',
        ],
        'widthInMillimeter' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Height of the Parcel.
     * Format: int32
     */
    public int $heightInMillimeter {
        set {
            $this->assigning('heightInMillimeter', $value);
            $this->heightInMillimeter = $value;
        }
    }
    /**
     * Length of the Parcel.
     * Format: int32
     */
    public int $lengthInMillimeter {
        set {
            $this->assigning('lengthInMillimeter', $value);
            $this->lengthInMillimeter = $value;
        }
    }
    /**
     * Weight of the Parcel.
     * Format: int32
     */
    public int $weightInGram {
        set {
            $this->assigning('weightInGram', $value);
            $this->weightInGram = $value;
        }
    }
    /**
     * Width of the Parcel.
     * Format: int32
     */
    public int $widthInMillimeter {
        set {
            $this->assigning('widthInMillimeter', $value);
            $this->widthInMillimeter = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'heightInMillimeter' => is_int($value) ? $this->heightInMillimeter = $value : parent::assignMember($name, $value),
            'lengthInMillimeter' => is_int($value) ? $this->lengthInMillimeter = $value : parent::assignMember($name, $value),
            'weightInGram' => is_int($value) ? $this->weightInGram = $value : parent::assignMember($name, $value),
            'widthInMillimeter' => is_int($value) ? $this->widthInMillimeter = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
