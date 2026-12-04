<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Import;

/**
 * The `data` of the [Import Validation Failed Event](ctp:api:type:ImportValidationFailedEvent).
 */
final class ValidationFailedEventData extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'importContainerKey',
        'version',
    ];

    /**
     * The `id` of the Import Operation with the `validationFailed` state.
     */
    public string $id;
    /**
     * The `key` of the Import Container.
     */
    public string $importContainerKey;
    /**
     * The `version` of the Import Operation with the `validationFailed` state.
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'importContainerKey' => is_string($value) ? $this->importContainerKey = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
