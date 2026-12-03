<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetShippingMethodAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\EstimatedDelivery $estimatedDelivery;
    public \CommercetoolsSDK\DTOs\External\TaxRateDraft $externalTaxRate;
    public \CommercetoolsSDK\DTOs\ShippingMethod\ResourceIdentifier $shippingMethod;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'estimatedDelivery' => $value instanceof \stdClass ? $this->estimatedDelivery = new \CommercetoolsSDK\DTOs\EstimatedDelivery($value) : parent::assignMember($name, $value),
            'externalTaxRate' => $value instanceof \stdClass ? $this->externalTaxRate = new \CommercetoolsSDK\DTOs\External\TaxRateDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
