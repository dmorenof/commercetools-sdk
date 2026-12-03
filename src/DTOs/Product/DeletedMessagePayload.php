<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DeletedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'removedImageUrls',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Product\Projection $currentProjection;
    /**
     * List of image URLs that were removed during the [Delete Product](ctp:api:type:Product) request.
     */
    public \CommercetoolsSDK\Collections\StringCollection $removedImageUrls;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'removedImageUrls' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->removedImageUrls = new \CommercetoolsSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
