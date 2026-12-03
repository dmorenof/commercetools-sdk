<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice;

final class DeletedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'sku',
        'type',
    ];

    /**
     * SKU of the [ProductVariant](ctp:api:type:ProductVariant) to which the deleted Standalone Price was associated.
     */
    public string $sku;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
