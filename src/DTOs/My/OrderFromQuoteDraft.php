<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class OrderFromQuoteDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'version',
    ];

    /**
     * `id` of the [Quote](ctp:api:type:Quote) from which the Order is created.
     */
    public string $id;
    /**
     * Whether the `quoteState` of the referenced [Quote](ctp:api:type:Quote) should be set to `Accepted`.
     */
    public bool $quoteStateToAccepted;
    /**
     * Current `version` of the [Quote](ctp:api:type:Quote) from which the Order is created.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'quoteStateToAccepted' => is_bool($value) ? $this->quoteStateToAccepted = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
