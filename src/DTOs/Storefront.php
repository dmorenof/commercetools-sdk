<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Customer-facing URLs and policy links for the Store's storefront.
 * All fields are optional and only present when set.
 */
final class Storefront extends \SDKGenerator\Runtime\DTO
{
    /**
     * [RFC 6570](https://datatracker.ietf.org/doc/html/rfc6570) URI template for the customer-facing checkout page.
     * Must contain the `checkoutId` variable, for example `https://example.com/checkout/{checkoutId}`.
     */
    public string $checkoutUrlTemplate;
    /**
     * Absolute `https` URL of the storefront's contact page.
     */
    public string $contactUrl;
    /**
     * Absolute `https` URL of the storefront's cookie policy page.
     */
    public string $cookiePolicyUrl;
    /**
     * Absolute `https` URL of the storefront's FAQ page.
     */
    public string $faqUrl;
    /**
     * Absolute `https` URL of the storefront's imprint (legal notice) page.
     */
    public string $imprintUrl;
    /**
     * [RFC 6570](https://datatracker.ietf.org/doc/html/rfc6570) URI template for the customer-facing order status page.
     * Must contain the `orderId` variable, for example `https://example.com/orders/{orderId}`.
     */
    public string $orderUrlTemplate;
    /**
     * Absolute `https` URL of the storefront's privacy policy page.
     */
    public string $privacyPolicyUrl;
    /**
     * Absolute `https` URL of the storefront's refund policy page.
     */
    public string $refundPolicyUrl;
    /**
     * Absolute `https` URL of the storefront's shipping policy page.
     */
    public string $shippingPolicyUrl;
    /**
     * Absolute `https` URL of the storefront's terms of service page.
     */
    public string $termsOfServiceUrl;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'checkoutUrlTemplate' => is_string($value) ? $this->checkoutUrlTemplate = $value : parent::assignMember($name, $value),
            'contactUrl' => is_string($value) ? $this->contactUrl = $value : parent::assignMember($name, $value),
            'cookiePolicyUrl' => is_string($value) ? $this->cookiePolicyUrl = $value : parent::assignMember($name, $value),
            'faqUrl' => is_string($value) ? $this->faqUrl = $value : parent::assignMember($name, $value),
            'imprintUrl' => is_string($value) ? $this->imprintUrl = $value : parent::assignMember($name, $value),
            'orderUrlTemplate' => is_string($value) ? $this->orderUrlTemplate = $value : parent::assignMember($name, $value),
            'privacyPolicyUrl' => is_string($value) ? $this->privacyPolicyUrl = $value : parent::assignMember($name, $value),
            'refundPolicyUrl' => is_string($value) ? $this->refundPolicyUrl = $value : parent::assignMember($name, $value),
            'shippingPolicyUrl' => is_string($value) ? $this->shippingPolicyUrl = $value : parent::assignMember($name, $value),
            'termsOfServiceUrl' => is_string($value) ? $this->termsOfServiceUrl = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
