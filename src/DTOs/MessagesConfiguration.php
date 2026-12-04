<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Holds the configuration for the [Messages Query](/api/projects/messages) feature for the Project.
 */
final class MessagesConfiguration extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    protected const array VALIDATION = [
        'deleteDaysAfterCreation' => [
            'minimum' => 1,
            'maximum' => 90,
            'format' => 'int32',
        ],
    ];

    /**
     * Specifies the number of days each Message should be available via the [Messages Query](/api/projects/messages) API.
     * For Messages older than the specified period, it is not guaranteed that they are still accessible via the API.
     * This field may not be present on Projects created before 8 October 2018.
     * Format: int32
     */
    public int $deleteDaysAfterCreation {
        set {
            $this->assigning('deleteDaysAfterCreation', $value);
            $this->deleteDaysAfterCreation = $value;
        }
    }
    /**
     * When `true`, the [Messages Query](/api/projects/messages) feature is active.
     */
    public bool $enabled;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deleteDaysAfterCreation' => is_int($value) ? $this->deleteDaysAfterCreation = $value : parent::assignMember($name, $value),
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
