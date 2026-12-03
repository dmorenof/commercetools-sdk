<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetProductPriceCustomTypeAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'priceId',
    ];

    public \CommercetoolsSDK\DTOs\Field\Container $fields;
    /**
     * The `id` of the Embedded Price to update.
     */
    public string $priceId;
    /**
     * Whether only the staged Embedded Price is updated. If `false`, both the current and staged Embedded Price is updated.
     */
    public bool $staged;
    public \CommercetoolsSDK\DTOs\Type\ResourceIdentifier $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'priceId' => is_string($value) ? $this->priceId = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Type\ResourceIdentifier($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
