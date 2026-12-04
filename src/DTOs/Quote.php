<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Quote extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customLineItems',
        'id',
        'lastModifiedAt',
        'lineItems',
        'priceRoundingMode',
        'quoteRequest',
        'quoteState',
        'stagedQuote',
        'taxCalculationMode',
        'taxMode',
        'taxRoundingMode',
        'totalPrice',
        'version',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Address $billingAddress;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $businessUnit;
    /**
     * Message from the [Buyer](/api/quotes-overview#buyer) included in the [renegotiation request](ctp:api:type:QuoteRequestQuoteRenegotiationAction).
     */
    public string $buyerComment;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * The Custom Line Items for which the Quote is requested.
     */
    public \CommercetoolsSDK\Collections\Cart\LineItemsCollection $customLineItems;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    public \CommercetoolsSDK\DTOs\Customer\GroupReference $customerGroup;
    /**
     * Discounts that are only valid for the Quote and cannot be associated to any other Cart or Order.
     */
    public \CommercetoolsSDK\Collections\Cart\DirectDiscountsCollection $directDiscounts;
    /**
     * - If `true`, only [Direct Discounts](ctp:api:type:DirectDiscount) apply to the Quote. Matching [Cart Discounts](ctp:api:type:CartDiscount) are ignored, and Discount Codes cannot be added.
     * - If `false`, Cart Discounts, Discount Codes, and Direct Discounts apply to the Quote.
     */
    public bool $directDiscountsIgnoreCartDiscounts;
    public \CommercetoolsSDK\Enums\InventoryMode $inventoryMode;
    /**
     * Contains addresses for carts with multiple shipping addresses.
     * Line items reference these addresses under their `shippingDetails`.
     * The addresses captured here are not used to determine eligible shipping methods or the applicable tax rate.
     * Only the cart's `shippingAddress` is used for this.
     */
    public \CommercetoolsSDK\Collections\BusinessUnit\AddressesCollection $itemShippingAddresses;
    /**
     * User-defined unique identifier of the Quote.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * The Line Items for which the Quote is requested.
     */
    public \CommercetoolsSDK\Collections\Cart\LineItemsArray\LineItemsCollection $lineItems;
    public \CommercetoolsSDK\DTOs\Payment\Info $paymentInfo;
    public \CommercetoolsSDK\Enums\RoundingMode $priceRoundingMode;
    /**
     * The purchase order number is typically set by the [Buyer](/quotes-overview#buyer) on a [QuoteRequest](ctp:api:type:QuoteRequest) to
     * track the purchase order during the [quote and order flow](/api/quotes-overview#intended-workflow).
     */
    public string $purchaseOrderNumber;
    public \CommercetoolsSDK\DTOs\Quote\RequestReference $quoteRequest;
    public \CommercetoolsSDK\Enums\Quote\State $quoteState;
    /**
     * Message from the [Seller](/api/quotes-overview#seller) included in the offer.
     */
    public string $sellerComment;
    public \CommercetoolsSDK\DTOs\Address $shippingAddress;
    public \CommercetoolsSDK\DTOs\ShippingInfo $shippingInfo;
    public \CommercetoolsSDK\DTOs\ShippingRateInput $shippingRateInput;
    public \CommercetoolsSDK\DTOs\StagedQuoteReference $stagedQuote;
    public \CommercetoolsSDK\DTOs\State\Reference $state;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;
    public \CommercetoolsSDK\Enums\TaxCalculationMode $taxCalculationMode;
    public \CommercetoolsSDK\Enums\TaxMode $taxMode;
    public \CommercetoolsSDK\Enums\RoundingMode $taxRoundingMode;
    public \CommercetoolsSDK\DTOs\Taxed\Price $taxedPrice;
    public \CommercetoolsSDK\DTOs\TypedMoney $totalPrice;
    /**
     * Expiration date for the Quote. Once a Quote expires, it cannot be ordered.
     * Format: date-time
     */
    public string $validTo;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'businessUnit' => $value instanceof \stdClass ? $this->businessUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'buyerComment' => is_string($value) ? $this->buyerComment = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'customLineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->customLineItems = new \CommercetoolsSDK\Collections\Cart\LineItemsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Custom\LineItem::class)) : parent::assignMember($name, $value),
            'directDiscounts' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->directDiscounts = new \CommercetoolsSDK\Collections\Cart\DirectDiscountsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\DirectDiscount::class)) : parent::assignMember($name, $value),
            'directDiscountsIgnoreCartDiscounts' => is_bool($value) ? $this->directDiscountsIgnoreCartDiscounts = $value : parent::assignMember($name, $value),
            'inventoryMode' => is_string($value) ? $this->inventoryMode = \CommercetoolsSDK\Enums\InventoryMode::from($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lineItems' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->lineItems = new \CommercetoolsSDK\Collections\Cart\LineItemsArray\LineItemsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\LineItem::class)) : parent::assignMember($name, $value),
            'paymentInfo' => $value instanceof \stdClass ? $this->paymentInfo = new \CommercetoolsSDK\DTOs\Payment\Info($value) : parent::assignMember($name, $value),
            'priceRoundingMode' => is_string($value) ? $this->priceRoundingMode = \CommercetoolsSDK\Enums\RoundingMode::from($value) : parent::assignMember($name, $value),
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            'quoteState' => is_string($value) ? $this->quoteState = \CommercetoolsSDK\Enums\Quote\State::from($value) : parent::assignMember($name, $value),
            'sellerComment' => is_string($value) ? $this->sellerComment = $value : parent::assignMember($name, $value),
            'shippingInfo' => $value instanceof \stdClass ? $this->shippingInfo = new \CommercetoolsSDK\DTOs\ShippingInfo($value) : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            'taxCalculationMode' => is_string($value) ? $this->taxCalculationMode = \CommercetoolsSDK\Enums\TaxCalculationMode::from($value) : parent::assignMember($name, $value),
            'taxMode' => is_string($value) ? $this->taxMode = \CommercetoolsSDK\Enums\TaxMode::from($value) : parent::assignMember($name, $value),
            'taxRoundingMode' => is_string($value) ? $this->taxRoundingMode = \CommercetoolsSDK\Enums\RoundingMode::from($value) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\Price($value) : parent::assignMember($name, $value),
            'validTo' => is_string($value) ? $this->validTo = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
