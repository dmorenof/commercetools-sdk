<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class OrderFromCartDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'version',
    ];

    /**
     * `id` of the [Cart](ctp:api:type:Cart) from which the Order is created.
     */
    public string $id;
    /**
     * Current `version` of the [Cart](ctp:api:type:Cart) from which the Order is created.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
