<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class ChangePassword extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currentPassword',
        'id',
        'newPassword',
        'version',
    ];

    /**
     * Current password of the Customer.
     *
     * If the current password does not match, an [InvalidCurrentPassword](ctp:api:type:InvalidCurrentPasswordError) error is returned.
     */
    public string $currentPassword;
    /**
     * Unique identifier of the Customer.
     */
    public string $id;
    /**
     * New password to be set.
     */
    public string $newPassword;
    /**
     * Expected version of the Customer on which the changes should be applied.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currentPassword' => is_string($value) ? $this->currentPassword = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'newPassword' => is_string($value) ? $this->newPassword = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
