<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Information that helps track a Parcel.
 */
final class TrackingData extends \SDKGenerator\Runtime\DTO
{
    /**
     * Name of the carrier that delivers the Parcel.
     */
    public string $carrier;
    /**
     * Whether the Parcel is being returned. If `false`, the Parcel is being delivered to the customer.
     */
    public bool $isReturn;
    /**
     * Name of the provider that serves as facade to several carriers.
     */
    public string $provider;
    /**
     * Transaction identifier with the `provider`.
     */
    public string $providerTransaction;
    /**
     * Identifier to track the Parcel.
     */
    public string $trackingId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'carrier' => is_string($value) ? $this->carrier = $value : parent::assignMember($name, $value),
            'isReturn' => is_bool($value) ? $this->isReturn = $value : parent::assignMember($name, $value),
            'provider' => is_string($value) ? $this->provider = $value : parent::assignMember($name, $value),
            'providerTransaction' => is_string($value) ? $this->providerTransaction = $value : parent::assignMember($name, $value),
            'trackingId' => is_string($value) ? $this->trackingId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
