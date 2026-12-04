<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * User-provided identifiers present on the resource for which the Message is created. The value of the identifier stored in the Message corresponds to the one that was set on the resource at the version shown in `resourceVersion`.
 */
final class UserProvidedIdentifiers extends \SDKGenerator\Runtime\DTO
{
    public \CommercetoolsSDK\DTOs\ContainerAndKey $containerAndKey;
    /**
     * User-provided unique identifier of a [Customer](ctp:api:type:Customer).
     */
    public string $customerNumber;
    /**
     * User-provided unique identifier of the resource.
     */
    public string $externalId;
    /**
     * User-provided unique identifier of the resource.
     */
    public string $key;
    /**
     * User-provided unique identifier of an [Order](ctp:api:type:Order).
     */
    public string $orderNumber;
    /**
     * Unique SKU of a [Product Variant](ctp:api:type:ProductVariant).
     */
    public string $sku;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'containerAndKey' => $value instanceof \stdClass ? $this->containerAndKey = new \CommercetoolsSDK\DTOs\ContainerAndKey($value) : parent::assignMember($name, $value),
            'customerNumber' => is_string($value) ? $this->customerNumber = $value : parent::assignMember($name, $value),
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'orderNumber' => is_string($value) ? $this->orderNumber = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
