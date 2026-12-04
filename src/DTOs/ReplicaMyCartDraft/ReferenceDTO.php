<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ReplicaMyCartDraft;

final class ReferenceDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\CommercetoolsSDK\DTOs\Cart\Reference::class, \CommercetoolsSDK\DTOs\Order\Reference::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'CartReference',
        ],
        [
            'kind' => 'reference',
            'ref' => 'OrderReference',
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'Address' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseAddress',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                    ],
                ],
            ],
        ],
        'Allocation' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'Asset' => [
            'kind' => 'object',
            'properties' => [
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'description' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'key' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 256,
                        'pattern' => '^[A-Za-z0-9_-]+$',
                    ],
                ],
                'name' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'sources' => [
                    'kind' => 'array',
                    'rules' => [
                        'minItems' => 1,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'AssetSource',
                    ],
                ],
                'tags' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'string',
                    ],
                ],
            ],
            'required' => [
                'id',
                'name',
                'sources',
            ],
        ],
        'AssetDimensions' => [
            'kind' => 'object',
            'properties' => [
                'h' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
                'w' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
            ],
            'required' => [
                'h',
                'w',
            ],
        ],
        'AssetSource' => [
            'kind' => 'object',
            'properties' => [
                'contentType' => [
                    'kind' => 'string',
                ],
                'dimensions' => [
                    'kind' => 'reference',
                    'ref' => 'AssetDimensions',
                ],
                'key' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 256,
                        'pattern' => '^[A-Za-z0-9_-]+$',
                    ],
                ],
                'uri' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'uri',
            ],
        ],
        'Attribute' => [
            'kind' => 'object',
            'properties' => [
                'name' => [
                    'kind' => 'string',
                ],
                'value' => [
                    'kind' => 'mixed',
                ],
            ],
            'required' => [
                'name',
                'value',
            ],
        ],
        'AttributeConstraintEnum' => [
            'kind' => 'string',
            'enum' => [
                'CombinationUnique',
                'None',
                'SameForAll',
                'Unique',
            ],
        ],
        'AttributeDefinition' => [
            'kind' => 'object',
            'properties' => [
                'attributeConstraint' => [
                    'kind' => 'reference',
                    'ref' => 'AttributeConstraintEnum',
                ],
                'inputHint' => [
                    'kind' => 'reference',
                    'ref' => 'TextInputHint',
                ],
                'inputTip' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'isRequired' => [
                    'kind' => 'boolean',
                ],
                'isSearchable' => [
                    'kind' => 'boolean',
                ],
                'label' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'level' => [
                    'kind' => 'string',
                    'enum' => [
                        'Product',
                        'Variant',
                    ],
                ],
                'name' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 256,
                        'pattern' => '^[A-Za-z0-9_-]+$',
                    ],
                ],
                'savedToLineItem' => [
                    'kind' => 'boolean',
                ],
                'type' => [
                    'kind' => 'reference',
                    'ref' => 'AttributeType',
                ],
            ],
            'required' => [
                'attributeConstraint',
                'inputHint',
                'isRequired',
                'isSearchable',
                'label',
                'level',
                'name',
                'savedToLineItem',
                'type',
            ],
        ],
        'AttributeType' => [
            'kind' => 'object',
            'properties' => [
                'name' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'name',
            ],
        ],
        'Attribution' => [
            'kind' => 'object',
            'properties' => [
                'clientId' => [
                    'kind' => 'string',
                ],
                'source' => [
                    'kind' => 'reference',
                    'ref' => 'AttributionSource',
                ],
            ],
            'required' => [
                'source',
            ],
        ],
        'AttributionSource' => [
            'kind' => 'string',
            'enum' => [
                'Export',
                'Import',
                'IntakeAgent',
                'ManagedCommerceMCP',
                'ProductEnrichmentAgent',
                'PromotionsAgent',
            ],
        ],
        'BaseAddress' => [
            'kind' => 'object',
            'properties' => [
                'additionalAddressInfo' => [
                    'kind' => 'string',
                ],
                'additionalStreetInfo' => [
                    'kind' => 'string',
                ],
                'apartment' => [
                    'kind' => 'string',
                ],
                'building' => [
                    'kind' => 'string',
                ],
                'city' => [
                    'kind' => 'string',
                ],
                'company' => [
                    'kind' => 'string',
                ],
                'country' => [
                    'kind' => 'reference',
                    'ref' => 'CountryCode',
                ],
                'department' => [
                    'kind' => 'string',
                ],
                'email' => [
                    'kind' => 'string',
                ],
                'externalId' => [
                    'kind' => 'string',
                ],
                'fax' => [
                    'kind' => 'string',
                ],
                'firstName' => [
                    'kind' => 'string',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'key' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 256,
                        'pattern' => '^[A-Za-z0-9_-]+$',
                    ],
                ],
                'lastName' => [
                    'kind' => 'string',
                ],
                'mobile' => [
                    'kind' => 'string',
                ],
                'pOBox' => [
                    'kind' => 'string',
                ],
                'phone' => [
                    'kind' => 'string',
                ],
                'postalCode' => [
                    'kind' => 'string',
                ],
                'region' => [
                    'kind' => 'string',
                ],
                'salutation' => [
                    'kind' => 'string',
                ],
                'state' => [
                    'kind' => 'string',
                ],
                'streetName' => [
                    'kind' => 'string',
                ],
                'streetNumber' => [
                    'kind' => 'string',
                ],
                'title' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'country',
            ],
        ],
        'BaseResource' => [
            'kind' => 'object',
            'properties' => [
                'createdAt' => [
                    'kind' => 'string',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'lastModifiedAt' => [
                    'kind' => 'string',
                ],
                'version' => [
                    'kind' => 'integer',
                ],
            ],
            'required' => [
                'createdAt',
                'id',
                'lastModifiedAt',
                'version',
            ],
        ],
        'BusinessUnitKeyReference' => [
            'kind' => 'object',
            'properties' => [
                'key' => [
                    'kind' => 'string',
                ],
                'typeId' => [
                    'kind' => 'reference',
                    'ref' => 'ReferenceTypeId',
                ],
            ],
            'required' => [
                'key',
                'typeId',
            ],
        ],
        'Cart' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'anonymousId' => [
                            'kind' => 'string',
                        ],
                        'billingAddress' => [
                            'kind' => 'reference',
                            'ref' => 'Address',
                        ],
                        'businessUnit' => [
                            'kind' => 'reference',
                            'ref' => 'BusinessUnitKeyReference',
                        ],
                        'cartState' => [
                            'kind' => 'string',
                            'enum' => [
                                'Active',
                                'Frozen',
                                'Merged',
                                'Ordered',
                            ],
                        ],
                        'country' => [
                            'kind' => 'reference',
                            'ref' => 'CountryCode',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'customLineItems' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CustomLineItem',
                            ],
                        ],
                        'customerEmail' => [
                            'kind' => 'string',
                        ],
                        'customerGroup' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerGroupReference',
                        ],
                        'customerId' => [
                            'kind' => 'string',
                        ],
                        'deleteDaysAfterLastModification' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                                'maximum' => 365250,
                            ],
                        ],
                        'directDiscounts' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'DirectDiscount',
                            ],
                        ],
                        'directDiscountsIgnoreCartDiscounts' => [
                            'kind' => 'boolean',
                        ],
                        'discountCodes' => [
                            'kind' => 'array',
                            'rules' => [
                                'maxItems' => 10,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'DiscountCodeInfo',
                            ],
                        ],
                        'discountOnTotalPrice' => [
                            'kind' => 'reference',
                            'ref' => 'DiscountOnTotalPrice',
                        ],
                        'discountTypeCombination' => [
                            'kind' => 'reference',
                            'ref' => 'DiscountTypeCombination',
                        ],
                        'freezeStrategy' => [
                            'kind' => 'string',
                            'enum' => [
                                'HardFreeze',
                                'SoftFreeze',
                            ],
                        ],
                        'inventoryMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'None',
                                'ReserveOnCart',
                                'ReserveOnOrder',
                                'TrackOnly',
                            ],
                        ],
                        'itemShippingAddresses' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Address',
                            ],
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'lineItems' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'LineItem',
                            ],
                        ],
                        'locale' => [
                            'kind' => 'reference',
                            'ref' => 'Locale',
                        ],
                        'lock' => [
                            'kind' => 'reference',
                            'ref' => 'CartLock',
                        ],
                        'origin' => [
                            'kind' => 'string',
                            'enum' => [
                                'Customer',
                                'Merchant',
                                'Quote',
                                'RecurringOrder',
                            ],
                        ],
                        'paymentInfo' => [
                            'kind' => 'reference',
                            'ref' => 'PaymentInfo',
                        ],
                        'priceRoundingMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'HalfDown',
                                'HalfEven',
                                'HalfUp',
                            ],
                        ],
                        'purchaseOrderNumber' => [
                            'kind' => 'string',
                        ],
                        'recurringPaymentConfiguration' => [
                            'kind' => 'reference',
                            'ref' => 'RecurringPaymentConfiguration',
                        ],
                        'refusedGifts' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CartDiscountReference',
                            ],
                        ],
                        'shipping' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Shipping',
                            ],
                        ],
                        'shippingAddress' => [
                            'kind' => 'reference',
                            'ref' => 'Address',
                        ],
                        'shippingCustomFields' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'shippingInfo' => [
                            'kind' => 'reference',
                            'ref' => 'ShippingInfo',
                        ],
                        'shippingKey' => [
                            'kind' => 'string',
                        ],
                        'shippingMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'Multiple',
                                'Single',
                            ],
                        ],
                        'shippingRateInput' => [
                            'kind' => 'reference',
                            'ref' => 'ShippingRateInput',
                        ],
                        'store' => [
                            'kind' => 'reference',
                            'ref' => 'StoreKeyReference',
                        ],
                        'taxCalculationMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'LineItemLevel',
                                'UnitPriceLevel',
                            ],
                        ],
                        'taxMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'Disabled',
                                'External',
                                'ExternalAmount',
                                'Platform',
                            ],
                        ],
                        'taxRoundingMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'HalfDown',
                                'HalfEven',
                                'HalfUp',
                            ],
                        ],
                        'taxedPrice' => [
                            'kind' => 'reference',
                            'ref' => 'TaxedPrice',
                        ],
                        'taxedShippingPrice' => [
                            'kind' => 'reference',
                            'ref' => 'TaxedPrice',
                        ],
                        'totalLineItemQuantity' => [
                            'kind' => 'integer',
                        ],
                        'totalPrice' => [
                            'kind' => 'reference',
                            'ref' => 'CentPrecisionMoney',
                        ],
                        'warnings' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'WarningObject',
                            ],
                        ],
                    ],
                    'required' => [
                        'cartState',
                        'customLineItems',
                        'directDiscounts',
                        'discountCodes',
                        'inventoryMode',
                        'itemShippingAddresses',
                        'lineItems',
                        'origin',
                        'priceRoundingMode',
                        'refusedGifts',
                        'shipping',
                        'shippingMode',
                        'taxCalculationMode',
                        'taxMode',
                        'taxRoundingMode',
                        'totalPrice',
                    ],
                ],
            ],
        ],
        'CartDiscount' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'cartPredicate' => [
                            'kind' => 'string',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'description' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'discountGroup' => [
                            'kind' => 'reference',
                            'ref' => 'DiscountGroupReference',
                        ],
                        'isActive' => [
                            'kind' => 'boolean',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'recurringOrderScope' => [
                            'kind' => 'reference',
                            'ref' => 'RecurringOrderScope',
                        ],
                        'references' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Reference',
                            ],
                        ],
                        'requiresDiscountCode' => [
                            'kind' => 'boolean',
                        ],
                        'sortOrder' => [
                            'kind' => 'string',
                        ],
                        'stackingMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'Stacking',
                                'StopAfterThisDiscount',
                            ],
                        ],
                        'stores' => [
                            'kind' => 'array',
                            'rules' => [
                                'maxItems' => 500,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'StoreKeyReference',
                            ],
                        ],
                        'target' => [
                            'kind' => 'reference',
                            'ref' => 'CartDiscountTarget',
                        ],
                        'validFrom' => [
                            'kind' => 'string',
                        ],
                        'validUntil' => [
                            'kind' => 'string',
                        ],
                        'value' => [
                            'kind' => 'reference',
                            'ref' => 'CartDiscountValue',
                        ],
                    ],
                    'required' => [
                        'cartPredicate',
                        'isActive',
                        'name',
                        'recurringOrderScope',
                        'references',
                        'requiresDiscountCode',
                        'sortOrder',
                        'stackingMode',
                        'stores',
                        'value',
                    ],
                ],
            ],
        ],
        'CartDiscountReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'CartDiscount',
                        ],
                    ],
                ],
            ],
        ],
        'CartDiscountTarget' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'CartDiscountValue' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'CartLock' => [
            'kind' => 'object',
            'properties' => [
                'clientId' => [
                    'kind' => 'string',
                ],
                'createdAt' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'clientId',
                'createdAt',
            ],
        ],
        'CartReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'Cart',
                        ],
                    ],
                ],
            ],
        ],
        'CentPrecisionMoney' => [
            'kind' => 'object',
            'properties' => [
                'centAmount' => [
                    'kind' => 'integer',
                ],
                'currencyCode' => [
                    'kind' => 'reference',
                    'ref' => 'CurrencyCode',
                ],
                'fractionDigits' => [
                    'kind' => 'integer',
                    'rules' => [
                        'maximum' => 3,
                        'format' => 'int32',
                    ],
                ],
                'type' => [
                    'kind' => 'reference',
                    'ref' => 'MoneyType',
                ],
            ],
            'required' => [
                'centAmount',
                'currencyCode',
                'fractionDigits',
                'type',
            ],
        ],
        'Channel' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'address' => [
                            'kind' => 'reference',
                            'ref' => 'Address',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'description' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'geoLocation' => [
                            'kind' => 'reference',
                            'ref' => 'GeoJson',
                        ],
                        'key' => [
                            'kind' => 'string',
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'reviewRatingStatistics' => [
                            'kind' => 'reference',
                            'ref' => 'ReviewRatingStatistics',
                        ],
                        'roles' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'ChannelRoleEnum',
                            ],
                        ],
                    ],
                    'required' => [
                        'key',
                        'roles',
                    ],
                ],
            ],
        ],
        'ChannelReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'Channel',
                        ],
                    ],
                ],
            ],
        ],
        'ChannelRoleEnum' => [
            'kind' => 'string',
            'enum' => [
                'InventorySupply',
                'OrderExport',
                'OrderImport',
                'Primary',
                'ProductDistribution',
            ],
        ],
        'ClientLogging' => [
            'kind' => 'object',
            'properties' => [
                'anonymousId' => [
                    'kind' => 'string',
                ],
                'associate' => [
                    'kind' => 'reference',
                    'ref' => 'CustomerReference',
                ],
                'clientId' => [
                    'kind' => 'string',
                ],
                'customer' => [
                    'kind' => 'reference',
                    'ref' => 'CustomerReference',
                ],
                'externalUserId' => [
                    'kind' => 'string',
                    'rules' => [
                        'maxLength' => 128,
                    ],
                ],
                'isPlatformClient' => [
                    'kind' => 'boolean',
                ],
            ],
        ],
        'CountryCode' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[A-Z]{2}$',
            ],
        ],
        'CreatedBy' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'ClientLogging',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'anonymousId' => [
                            'kind' => 'string',
                        ],
                        'associate' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerReference',
                        ],
                        'attributedTo' => [
                            'kind' => 'reference',
                            'ref' => 'Attribution',
                        ],
                        'clientId' => [
                            'kind' => 'string',
                        ],
                        'customer' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerReference',
                        ],
                        'externalUserId' => [
                            'kind' => 'string',
                            'rules' => [
                                'maxLength' => 128,
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'CurrencyCode' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[A-Z]{3}0?$',
            ],
        ],
        'CustomFieldValue' => [
            'kind' => 'mixed',
        ],
        'CustomFields' => [
            'kind' => 'object',
            'properties' => [
                'fields' => [
                    'kind' => 'reference',
                    'ref' => 'FieldContainer',
                ],
                'type' => [
                    'kind' => 'reference',
                    'ref' => 'TypeReference',
                ],
            ],
            'required' => [
                'fields',
                'type',
            ],
        ],
        'CustomLineItem' => [
            'kind' => 'object',
            'properties' => [
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'discountedPricePerQuantity' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'DiscountedLineItemPriceForQuantity',
                    ],
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'key' => [
                    'kind' => 'string',
                ],
                'money' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
                'name' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'perMethodTaxRate' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'MethodTaxRate',
                    ],
                ],
                'priceMode' => [
                    'kind' => 'reference',
                    'ref' => 'CustomLineItemPriceMode',
                ],
                'quantity' => [
                    'kind' => 'integer',
                ],
                'recurrenceInfo' => [
                    'kind' => 'reference',
                    'ref' => 'CustomLineItemRecurrenceInfo',
                ],
                'shippingDetails' => [
                    'kind' => 'reference',
                    'ref' => 'ItemShippingDetails',
                ],
                'slug' => [
                    'kind' => 'string',
                ],
                'state' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'ItemState',
                    ],
                ],
                'taxCategory' => [
                    'kind' => 'reference',
                    'ref' => 'TaxCategoryReference',
                ],
                'taxRate' => [
                    'kind' => 'reference',
                    'ref' => 'TaxRate',
                ],
                'taxedPrice' => [
                    'kind' => 'reference',
                    'ref' => 'TaxedItemPrice',
                ],
                'taxedPricePortions' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'MethodTaxedPrice',
                    ],
                ],
                'totalPrice' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
            ],
            'required' => [
                'discountedPricePerQuantity',
                'id',
                'money',
                'name',
                'perMethodTaxRate',
                'priceMode',
                'quantity',
                'slug',
                'state',
                'taxedPricePortions',
                'totalPrice',
            ],
        ],
        'CustomLineItemPriceMode' => [
            'kind' => 'string',
            'enum' => [
                'External',
                'Standard',
            ],
        ],
        'CustomLineItemRecurrenceInfo' => [
            'kind' => 'object',
            'properties' => [
                'recurrencePolicy' => [
                    'kind' => 'reference',
                    'ref' => 'RecurrencePolicyReference',
                ],
            ],
            'required' => [
                'recurrencePolicy',
            ],
        ],
        'Customer' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'addresses' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Address',
                            ],
                        ],
                        'authenticationMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'ExternalAuth',
                                'Password',
                            ],
                        ],
                        'billingAddressIds' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'string',
                            ],
                        ],
                        'companyName' => [
                            'kind' => 'string',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'customerGroup' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerGroupReference',
                        ],
                        'customerGroupAssignments' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CustomerGroupAssignment',
                            ],
                        ],
                        'customerNumber' => [
                            'kind' => 'string',
                        ],
                        'dateOfBirth' => [
                            'kind' => 'string',
                        ],
                        'defaultBillingAddressId' => [
                            'kind' => 'string',
                        ],
                        'defaultShippingAddressId' => [
                            'kind' => 'string',
                        ],
                        'email' => [
                            'kind' => 'string',
                        ],
                        'externalId' => [
                            'kind' => 'string',
                        ],
                        'firstName' => [
                            'kind' => 'string',
                        ],
                        'isEmailVerified' => [
                            'kind' => 'boolean',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'lastName' => [
                            'kind' => 'string',
                        ],
                        'locale' => [
                            'kind' => 'reference',
                            'ref' => 'Locale',
                        ],
                        'middleName' => [
                            'kind' => 'string',
                        ],
                        'password' => [
                            'kind' => 'string',
                        ],
                        'salutation' => [
                            'kind' => 'string',
                        ],
                        'shippingAddressIds' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'string',
                            ],
                        ],
                        'stores' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'StoreKeyReference',
                            ],
                        ],
                        'title' => [
                            'kind' => 'string',
                        ],
                        'vatId' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'addresses',
                        'authenticationMode',
                        'billingAddressIds',
                        'customerGroupAssignments',
                        'email',
                        'isEmailVerified',
                        'shippingAddressIds',
                        'stores',
                    ],
                ],
            ],
        ],
        'CustomerGroup' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'name' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'name',
                    ],
                ],
            ],
        ],
        'CustomerGroupAssignment' => [
            'kind' => 'object',
            'properties' => [
                'customerGroup' => [
                    'kind' => 'reference',
                    'ref' => 'CustomerGroupReference',
                ],
            ],
            'required' => [
                'customerGroup',
            ],
        ],
        'CustomerGroupReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerGroup',
                        ],
                    ],
                ],
            ],
        ],
        'CustomerReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'Customer',
                        ],
                    ],
                ],
            ],
        ],
        'Delivery' => [
            'kind' => 'object',
            'properties' => [
                'address' => [
                    'kind' => 'reference',
                    'ref' => 'Address',
                ],
                'createdAt' => [
                    'kind' => 'string',
                ],
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'items' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'DeliveryItem',
                    ],
                ],
                'key' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 256,
                        'pattern' => '^[a-zA-Z0-9_-]',
                    ],
                ],
                'parcels' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Parcel',
                    ],
                ],
            ],
            'required' => [
                'createdAt',
                'id',
                'items',
                'parcels',
            ],
        ],
        'DeliveryItem' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'string',
                ],
                'quantity' => [
                    'kind' => 'integer',
                ],
            ],
            'required' => [
                'id',
                'quantity',
            ],
        ],
        'DirectDiscount' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'string',
                ],
                'participateInBestDealSelection' => [
                    'kind' => 'boolean',
                ],
                'target' => [
                    'kind' => 'reference',
                    'ref' => 'CartDiscountTarget',
                ],
                'value' => [
                    'kind' => 'reference',
                    'ref' => 'CartDiscountValue',
                ],
            ],
            'required' => [
                'id',
                'value',
            ],
        ],
        'DiscountCode' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'applicationVersion' => [
                            'kind' => 'integer',
                        ],
                        'cartDiscounts' => [
                            'kind' => 'array',
                            'rules' => [
                                'minItems' => 1,
                                'maxItems' => 10,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CartDiscountReference',
                            ],
                        ],
                        'cartPredicate' => [
                            'kind' => 'string',
                        ],
                        'code' => [
                            'kind' => 'string',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'description' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'groups' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'string',
                            ],
                        ],
                        'isActive' => [
                            'kind' => 'boolean',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'maxApplications' => [
                            'kind' => 'integer',
                        ],
                        'maxApplicationsPerCustomer' => [
                            'kind' => 'integer',
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'references' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Reference',
                            ],
                        ],
                        'stores' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'StoreKeyReference',
                            ],
                        ],
                        'validFrom' => [
                            'kind' => 'string',
                        ],
                        'validUntil' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'cartDiscounts',
                        'code',
                        'groups',
                        'isActive',
                        'references',
                        'stores',
                    ],
                ],
            ],
        ],
        'DiscountCodeInfo' => [
            'kind' => 'object',
            'properties' => [
                'discountCode' => [
                    'kind' => 'reference',
                    'ref' => 'DiscountCodeReference',
                ],
                'state' => [
                    'kind' => 'reference',
                    'ref' => 'DiscountCodeState',
                ],
            ],
            'required' => [
                'discountCode',
                'state',
            ],
        ],
        'DiscountCodeReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'DiscountCode',
                        ],
                    ],
                ],
            ],
        ],
        'DiscountCodeState' => [
            'kind' => 'string',
            'enum' => [
                'ApplicationStoppedByGroupBestDeal',
                'ApplicationStoppedByPreviousDiscount',
                'DoesNotMatchCart',
                'MatchesCart',
                'MaxApplicationReached',
                'NotActive',
                'NotValid',
            ],
        ],
        'DiscountGroup' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'description' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'isActive' => [
                            'kind' => 'boolean',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'sortOrder' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'isActive',
                        'key',
                        'sortOrder',
                    ],
                ],
            ],
        ],
        'DiscountGroupReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'DiscountGroup',
                        ],
                    ],
                ],
            ],
        ],
        'DiscountOnTotalPrice' => [
            'kind' => 'object',
            'properties' => [
                'discountedAmount' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
                'discountedGrossAmount' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
                'discountedNetAmount' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
                'includedDiscounts' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'DiscountedTotalPricePortion',
                    ],
                ],
            ],
            'required' => [
                'discountedAmount',
                'includedDiscounts',
            ],
        ],
        'DiscountTypeCombination' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'DiscountedLineItemPortion' => [
            'kind' => 'object',
            'properties' => [
                'discount' => [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                'discountedAmount' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
            ],
            'required' => [
                'discount',
                'discountedAmount',
            ],
        ],
        'DiscountedLineItemPrice' => [
            'kind' => 'object',
            'properties' => [
                'includedDiscounts' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'DiscountedLineItemPortion',
                    ],
                ],
                'value' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
            ],
            'required' => [
                'includedDiscounts',
                'value',
            ],
        ],
        'DiscountedLineItemPriceForQuantity' => [
            'kind' => 'object',
            'properties' => [
                'discountedPrice' => [
                    'kind' => 'reference',
                    'ref' => 'DiscountedLineItemPrice',
                ],
                'quantity' => [
                    'kind' => 'integer',
                ],
            ],
            'required' => [
                'discountedPrice',
                'quantity',
            ],
        ],
        'DiscountedPrice' => [
            'kind' => 'object',
            'properties' => [
                'discount' => [
                    'kind' => 'reference',
                    'ref' => 'ProductDiscountReference',
                ],
                'value' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
            ],
            'required' => [
                'discount',
                'value',
            ],
        ],
        'DiscountedTotalPricePortion' => [
            'kind' => 'object',
            'properties' => [
                'discount' => [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                'discountedAmount' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
            ],
            'required' => [
                'discount',
                'discountedAmount',
            ],
        ],
        'EstimatedDelivery' => [
            'kind' => 'object',
            'properties' => [
                'from' => [
                    'kind' => 'string',
                ],
                'until' => [
                    'kind' => 'string',
                ],
            ],
        ],
        'FieldContainer' => [
            'kind' => 'object',
            'additional' => [
                'kind' => 'reference',
                'ref' => 'CustomFieldValue',
            ],
        ],
        'FieldDefinition' => [
            'kind' => 'object',
            'properties' => [
                'inputHint' => [
                    'kind' => 'string',
                    'enum' => [
                        'MultiLine',
                        'SingleLine',
                    ],
                ],
                'label' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'name' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 36,
                        'pattern' => '^[A-Za-z0-9_-]+$',
                    ],
                ],
                'required' => [
                    'kind' => 'boolean',
                ],
                'type' => [
                    'kind' => 'reference',
                    'ref' => 'FieldType',
                ],
            ],
            'required' => [
                'label',
                'name',
                'required',
                'type',
            ],
        ],
        'FieldType' => [
            'kind' => 'object',
            'properties' => [
                'name' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'name',
            ],
        ],
        'GeoJson' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'Image' => [
            'kind' => 'object',
            'properties' => [
                'dimensions' => [
                    'kind' => 'reference',
                    'ref' => 'ImageDimensions',
                ],
                'label' => [
                    'kind' => 'string',
                ],
                'url' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'dimensions',
                'url',
            ],
        ],
        'ImageDimensions' => [
            'kind' => 'object',
            'properties' => [
                'h' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
                'w' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
            ],
            'required' => [
                'h',
                'w',
            ],
        ],
        'InventoryEntry' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'availableQuantity' => [
                            'kind' => 'integer',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'expectedDelivery' => [
                            'kind' => 'string',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'maxCartQuantity' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                            ],
                        ],
                        'minCartQuantity' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                            ],
                        ],
                        'quantityOnStock' => [
                            'kind' => 'integer',
                        ],
                        'reservationExpirationInMinutes' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                                'maximum' => 44640,
                                'format' => 'int32',
                            ],
                        ],
                        'restockableInDays' => [
                            'kind' => 'integer',
                        ],
                        'sku' => [
                            'kind' => 'string',
                        ],
                        'stockLevels' => [
                            'kind' => 'reference',
                            'ref' => 'InventoryEntryStockLevels',
                        ],
                        'supplyChannel' => [
                            'kind' => 'reference',
                            'ref' => 'ChannelReference',
                        ],
                    ],
                    'required' => [
                        'availableQuantity',
                        'quantityOnStock',
                        'sku',
                    ],
                ],
            ],
        ],
        'InventoryEntryReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'InventoryEntry',
                        ],
                    ],
                ],
            ],
        ],
        'InventoryEntryStockLevels' => [
            'kind' => 'object',
            'properties' => [
                'reorderPoint' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
                'safetyStock' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
            ],
        ],
        'InventoryMode' => [
            'kind' => 'string',
            'enum' => [
                'None',
                'ReserveOnCart',
                'ReserveOnOrder',
                'TrackOnly',
            ],
        ],
        'ItemShippingDetails' => [
            'kind' => 'object',
            'properties' => [
                'targets' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'ItemShippingTarget',
                    ],
                ],
                'valid' => [
                    'kind' => 'boolean',
                ],
            ],
            'required' => [
                'targets',
                'valid',
            ],
        ],
        'ItemShippingTarget' => [
            'kind' => 'object',
            'properties' => [
                'addressKey' => [
                    'kind' => 'string',
                ],
                'quantity' => [
                    'kind' => 'integer',
                ],
                'shippingMethodKey' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'addressKey',
                'quantity',
            ],
        ],
        'ItemState' => [
            'kind' => 'object',
            'properties' => [
                'quantity' => [
                    'kind' => 'integer',
                ],
                'state' => [
                    'kind' => 'reference',
                    'ref' => 'StateReference',
                ],
            ],
            'required' => [
                'quantity',
                'state',
            ],
        ],
        'LastModifiedBy' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'ClientLogging',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'attributedTo' => [
                            'kind' => 'reference',
                            'ref' => 'Attribution',
                        ],
                    ],
                ],
            ],
        ],
        'LineItem' => [
            'kind' => 'object',
            'properties' => [
                'addedAt' => [
                    'kind' => 'string',
                ],
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'discountedPricePerQuantity' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'DiscountedLineItemPriceForQuantity',
                    ],
                ],
                'distributionChannel' => [
                    'kind' => 'reference',
                    'ref' => 'ChannelReference',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'inventoryMode' => [
                    'kind' => 'reference',
                    'ref' => 'InventoryMode',
                ],
                'key' => [
                    'kind' => 'string',
                ],
                'lastModifiedAt' => [
                    'kind' => 'string',
                ],
                'lineItemMode' => [
                    'kind' => 'string',
                    'enum' => [
                        'GiftLineItem',
                        'Standard',
                    ],
                ],
                'name' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'perMethodTaxRate' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'MethodTaxRate',
                    ],
                ],
                'price' => [
                    'kind' => 'reference',
                    'ref' => 'Price',
                ],
                'priceMode' => [
                    'kind' => 'reference',
                    'ref' => 'LineItemPriceMode',
                ],
                'productId' => [
                    'kind' => 'string',
                ],
                'productKey' => [
                    'kind' => 'string',
                ],
                'productSlug' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'productType' => [
                    'kind' => 'reference',
                    'ref' => 'ProductTypeReference',
                ],
                'quantity' => [
                    'kind' => 'integer',
                ],
                'recurrenceInfo' => [
                    'kind' => 'reference',
                    'ref' => 'LineItemRecurrenceInfo',
                ],
                'reservation' => [
                    'kind' => 'reference',
                    'ref' => 'ReservationReference',
                ],
                'shippingDetails' => [
                    'kind' => 'reference',
                    'ref' => 'ItemShippingDetails',
                ],
                'state' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'ItemState',
                    ],
                ],
                'supplyChannel' => [
                    'kind' => 'reference',
                    'ref' => 'ChannelReference',
                ],
                'taxRate' => [
                    'kind' => 'reference',
                    'ref' => 'TaxRate',
                ],
                'taxedPrice' => [
                    'kind' => 'reference',
                    'ref' => 'TaxedItemPrice',
                ],
                'taxedPricePortions' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'MethodTaxedPrice',
                    ],
                ],
                'totalPrice' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'variant' => [
                    'kind' => 'reference',
                    'ref' => 'ProductVariant',
                ],
            ],
            'required' => [
                'discountedPricePerQuantity',
                'id',
                'lineItemMode',
                'name',
                'perMethodTaxRate',
                'price',
                'priceMode',
                'productId',
                'productType',
                'quantity',
                'state',
                'taxedPricePortions',
                'totalPrice',
                'variant',
            ],
        ],
        'LineItemPriceMode' => [
            'kind' => 'string',
            'enum' => [
                'ExternalPrice',
                'ExternalTotal',
                'Platform',
            ],
        ],
        'LineItemRecurrenceInfo' => [
            'kind' => 'object',
            'properties' => [
                'priceSelectionMode' => [
                    'kind' => 'reference',
                    'ref' => 'PriceSelectionMode',
                ],
                'recurrencePolicy' => [
                    'kind' => 'reference',
                    'ref' => 'RecurrencePolicyReference',
                ],
            ],
            'required' => [
                'priceSelectionMode',
                'recurrencePolicy',
            ],
        ],
        'Locale' => [
            'kind' => 'string',
        ],
        'LocalizedString' => [
            'kind' => 'object',
            'additional' => [
                'kind' => 'string',
            ],
        ],
        'Location' => [
            'kind' => 'object',
            'properties' => [
                'country' => [
                    'kind' => 'reference',
                    'ref' => 'CountryCode',
                ],
                'state' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'country',
            ],
        ],
        'MethodTaxRate' => [
            'kind' => 'object',
            'properties' => [
                'shippingMethodKey' => [
                    'kind' => 'string',
                ],
                'taxRate' => [
                    'kind' => 'reference',
                    'ref' => 'TaxRate',
                ],
            ],
            'required' => [
                'shippingMethodKey',
            ],
        ],
        'MethodTaxedPrice' => [
            'kind' => 'object',
            'properties' => [
                'shippingMethodKey' => [
                    'kind' => 'string',
                ],
                'taxedPrice' => [
                    'kind' => 'reference',
                    'ref' => 'TaxedItemPrice',
                ],
            ],
            'required' => [
                'shippingMethodKey',
            ],
        ],
        'Money' => [
            'kind' => 'object',
            'properties' => [
                'centAmount' => [
                    'kind' => 'integer',
                ],
                'currencyCode' => [
                    'kind' => 'reference',
                    'ref' => 'CurrencyCode',
                ],
            ],
            'required' => [
                'centAmount',
                'currencyCode',
            ],
        ],
        'MoneyType' => [
            'kind' => 'string',
            'enum' => [
                'centPrecision',
                'highPrecision',
            ],
        ],
        'Order' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'anonymousId' => [
                            'kind' => 'string',
                        ],
                        'billingAddress' => [
                            'kind' => 'reference',
                            'ref' => 'Address',
                        ],
                        'businessUnit' => [
                            'kind' => 'reference',
                            'ref' => 'BusinessUnitKeyReference',
                        ],
                        'cart' => [
                            'kind' => 'reference',
                            'ref' => 'CartReference',
                        ],
                        'completedAt' => [
                            'kind' => 'string',
                        ],
                        'country' => [
                            'kind' => 'reference',
                            'ref' => 'CountryCode',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'customLineItems' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CustomLineItem',
                            ],
                        ],
                        'customerEmail' => [
                            'kind' => 'string',
                        ],
                        'customerGroup' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerGroupReference',
                        ],
                        'customerId' => [
                            'kind' => 'string',
                        ],
                        'directDiscounts' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'DirectDiscount',
                            ],
                        ],
                        'directDiscountsIgnoreCartDiscounts' => [
                            'kind' => 'boolean',
                        ],
                        'discountCodes' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'DiscountCodeInfo',
                            ],
                        ],
                        'discountOnTotalPrice' => [
                            'kind' => 'reference',
                            'ref' => 'DiscountOnTotalPrice',
                        ],
                        'discountTypeCombination' => [
                            'kind' => 'reference',
                            'ref' => 'DiscountTypeCombination',
                        ],
                        'inventoryMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'None',
                                'ReserveOnCart',
                                'ReserveOnOrder',
                                'TrackOnly',
                            ],
                        ],
                        'itemShippingAddresses' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Address',
                            ],
                        ],
                        'lastMessageSequenceNumber' => [
                            'kind' => 'integer',
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'lineItems' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'LineItem',
                            ],
                        ],
                        'locale' => [
                            'kind' => 'reference',
                            'ref' => 'Locale',
                        ],
                        'orderNumber' => [
                            'kind' => 'string',
                        ],
                        'orderState' => [
                            'kind' => 'reference',
                            'ref' => 'OrderState',
                        ],
                        'origin' => [
                            'kind' => 'string',
                            'enum' => [
                                'Customer',
                                'Merchant',
                                'Quote',
                                'RecurringOrder',
                            ],
                        ],
                        'paymentInfo' => [
                            'kind' => 'reference',
                            'ref' => 'PaymentInfo',
                        ],
                        'paymentState' => [
                            'kind' => 'reference',
                            'ref' => 'PaymentState',
                        ],
                        'priceRoundingMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'HalfDown',
                                'HalfEven',
                                'HalfUp',
                            ],
                        ],
                        'purchaseOrderNumber' => [
                            'kind' => 'string',
                        ],
                        'quote' => [
                            'kind' => 'reference',
                            'ref' => 'QuoteReference',
                        ],
                        'recurringOrder' => [
                            'kind' => 'reference',
                            'ref' => 'RecurringOrderReference',
                        ],
                        'refusedGifts' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CartDiscountReference',
                            ],
                        ],
                        'returnInfo' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'ReturnInfo',
                            ],
                        ],
                        'shipmentState' => [
                            'kind' => 'reference',
                            'ref' => 'ShipmentState',
                        ],
                        'shipping' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Shipping',
                            ],
                        ],
                        'shippingAddress' => [
                            'kind' => 'reference',
                            'ref' => 'Address',
                        ],
                        'shippingCustomFields' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'shippingInfo' => [
                            'kind' => 'reference',
                            'ref' => 'ShippingInfo',
                        ],
                        'shippingKey' => [
                            'kind' => 'string',
                        ],
                        'shippingMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'Multiple',
                                'Single',
                            ],
                        ],
                        'shippingRateInput' => [
                            'kind' => 'reference',
                            'ref' => 'ShippingRateInput',
                        ],
                        'state' => [
                            'kind' => 'reference',
                            'ref' => 'StateReference',
                        ],
                        'store' => [
                            'kind' => 'reference',
                            'ref' => 'StoreKeyReference',
                        ],
                        'syncInfo' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'SyncInfo',
                            ],
                        ],
                        'taxCalculationMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'LineItemLevel',
                                'UnitPriceLevel',
                            ],
                        ],
                        'taxMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'Disabled',
                                'External',
                                'ExternalAmount',
                                'Platform',
                            ],
                        ],
                        'taxRoundingMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'HalfDown',
                                'HalfEven',
                                'HalfUp',
                            ],
                        ],
                        'taxedPrice' => [
                            'kind' => 'reference',
                            'ref' => 'TaxedPrice',
                        ],
                        'taxedShippingPrice' => [
                            'kind' => 'reference',
                            'ref' => 'TaxedPrice',
                        ],
                        'totalPrice' => [
                            'kind' => 'reference',
                            'ref' => 'CentPrecisionMoney',
                        ],
                    ],
                    'required' => [
                        'customLineItems',
                        'lineItems',
                        'orderState',
                        'origin',
                        'refusedGifts',
                        'shipping',
                        'shippingMode',
                        'syncInfo',
                        'totalPrice',
                    ],
                ],
            ],
        ],
        'OrderReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'Order',
                        ],
                    ],
                ],
            ],
        ],
        'OrderState' => [
            'kind' => 'string',
            'enum' => [
                'Cancelled',
                'Complete',
                'Confirmed',
                'Open',
            ],
        ],
        'Parcel' => [
            'kind' => 'object',
            'properties' => [
                'createdAt' => [
                    'kind' => 'string',
                ],
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'items' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'DeliveryItem',
                    ],
                ],
                'key' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 256,
                        'pattern' => '^[a-zA-Z0-9_-]',
                    ],
                ],
                'measurements' => [
                    'kind' => 'reference',
                    'ref' => 'ParcelMeasurements',
                ],
                'trackingData' => [
                    'kind' => 'reference',
                    'ref' => 'TrackingData',
                ],
            ],
            'required' => [
                'createdAt',
                'id',
            ],
        ],
        'ParcelMeasurements' => [
            'kind' => 'object',
            'properties' => [
                'heightInMillimeter' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
                'lengthInMillimeter' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
                'weightInGram' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
                'widthInMillimeter' => [
                    'kind' => 'integer',
                    'rules' => [
                        'format' => 'int32',
                    ],
                ],
            ],
        ],
        'Payment' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'amountAuthorized' => [
                            'kind' => 'reference',
                            'ref' => 'TypedMoney',
                        ],
                        'amountPaid' => [
                            'kind' => 'reference',
                            'ref' => 'TypedMoney',
                        ],
                        'amountPlanned' => [
                            'kind' => 'reference',
                            'ref' => 'CentPrecisionMoney',
                        ],
                        'amountRefunded' => [
                            'kind' => 'reference',
                            'ref' => 'TypedMoney',
                        ],
                        'anonymousId' => [
                            'kind' => 'string',
                        ],
                        'authorizedUntil' => [
                            'kind' => 'string',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'customer' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerReference',
                        ],
                        'externalId' => [
                            'kind' => 'string',
                        ],
                        'interfaceId' => [
                            'kind' => 'string',
                        ],
                        'interfaceInteractions' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CustomFields',
                            ],
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'paymentMethodInfo' => [
                            'kind' => 'reference',
                            'ref' => 'PaymentMethodInfo',
                        ],
                        'paymentStatus' => [
                            'kind' => 'reference',
                            'ref' => 'PaymentStatus',
                        ],
                        'transactions' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Transaction',
                            ],
                        ],
                    ],
                    'required' => [
                        'amountPlanned',
                        'interfaceInteractions',
                        'paymentMethodInfo',
                        'paymentStatus',
                        'transactions',
                    ],
                ],
            ],
        ],
        'PaymentInfo' => [
            'kind' => 'object',
            'properties' => [
                'payments' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'PaymentReference',
                    ],
                ],
            ],
            'required' => [
                'payments',
            ],
        ],
        'PaymentMethod' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'businessUnit' => [
                            'kind' => 'reference',
                            'ref' => 'BusinessUnitKeyReference',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'customer' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerReference',
                        ],
                        'default' => [
                            'kind' => 'boolean',
                        ],
                        'interfaceAccount' => [
                            'kind' => 'string',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'method' => [
                            'kind' => 'string',
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'paymentInterface' => [
                            'kind' => 'string',
                        ],
                        'paymentMethodStatus' => [
                            'kind' => 'string',
                            'enum' => [
                                'Active',
                                'Inactive',
                            ],
                        ],
                        'token' => [
                            'kind' => 'reference',
                            'ref' => 'PaymentMethodToken',
                        ],
                    ],
                    'required' => [
                        'default',
                        'paymentMethodStatus',
                    ],
                ],
            ],
        ],
        'PaymentMethodInfo' => [
            'kind' => 'object',
            'properties' => [
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'interfaceAccount' => [
                    'kind' => 'string',
                ],
                'method' => [
                    'kind' => 'string',
                ],
                'name' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'paymentInterface' => [
                    'kind' => 'string',
                ],
                'token' => [
                    'kind' => 'reference',
                    'ref' => 'PaymentMethodToken',
                ],
            ],
        ],
        'PaymentMethodReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'PaymentMethod',
                        ],
                    ],
                ],
            ],
        ],
        'PaymentMethodToken' => [
            'kind' => 'object',
            'properties' => [
                'value' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'value',
            ],
        ],
        'PaymentReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'Payment',
                        ],
                    ],
                ],
            ],
        ],
        'PaymentState' => [
            'kind' => 'string',
            'enum' => [
                'BalanceDue',
                'CreditOwed',
                'Failed',
                'Paid',
                'Pending',
            ],
        ],
        'PaymentStatus' => [
            'kind' => 'object',
            'properties' => [
                'interfaceCode' => [
                    'kind' => 'string',
                ],
                'interfaceText' => [
                    'kind' => 'string',
                ],
                'state' => [
                    'kind' => 'reference',
                    'ref' => 'StateReference',
                ],
            ],
        ],
        'PaymentStrategy' => [
            'kind' => 'string',
            'enum' => [
                'Checkout',
            ],
        ],
        'Price' => [
            'kind' => 'object',
            'properties' => [
                'channel' => [
                    'kind' => 'reference',
                    'ref' => 'ChannelReference',
                ],
                'country' => [
                    'kind' => 'reference',
                    'ref' => 'CountryCode',
                ],
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'customerGroup' => [
                    'kind' => 'reference',
                    'ref' => 'CustomerGroupReference',
                ],
                'discounted' => [
                    'kind' => 'reference',
                    'ref' => 'DiscountedPrice',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'key' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 256,
                        'pattern' => '^[A-Za-z0-9_-]+$',
                    ],
                ],
                'recurrencePolicy' => [
                    'kind' => 'reference',
                    'ref' => 'RecurrencePolicyReference',
                ],
                'tiers' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'PriceTier',
                    ],
                ],
                'validFrom' => [
                    'kind' => 'string',
                ],
                'validUntil' => [
                    'kind' => 'string',
                ],
                'value' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
            ],
            'required' => [
                'id',
                'value',
            ],
        ],
        'PriceSelectionMode' => [
            'kind' => 'string',
            'enum' => [
                'Dynamic',
                'Fixed',
            ],
        ],
        'PriceTier' => [
            'kind' => 'object',
            'properties' => [
                'minimumQuantity' => [
                    'kind' => 'integer',
                ],
                'value' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
            ],
            'required' => [
                'minimumQuantity',
                'value',
            ],
        ],
        'ProductDiscount' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'description' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'isActive' => [
                            'kind' => 'boolean',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'predicate' => [
                            'kind' => 'string',
                        ],
                        'references' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Reference',
                            ],
                        ],
                        'sortOrder' => [
                            'kind' => 'string',
                        ],
                        'validFrom' => [
                            'kind' => 'string',
                        ],
                        'validUntil' => [
                            'kind' => 'string',
                        ],
                        'value' => [
                            'kind' => 'reference',
                            'ref' => 'ProductDiscountValue',
                        ],
                    ],
                    'required' => [
                        'isActive',
                        'name',
                        'predicate',
                        'references',
                        'sortOrder',
                        'value',
                    ],
                ],
            ],
        ],
        'ProductDiscountReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'ProductDiscount',
                        ],
                    ],
                ],
            ],
        ],
        'ProductDiscountValue' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'ProductType' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'attributes' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'AttributeDefinition',
                            ],
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'description' => [
                            'kind' => 'string',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'name' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'description',
                        'name',
                    ],
                ],
            ],
        ],
        'ProductTypeReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'ProductType',
                        ],
                    ],
                ],
            ],
        ],
        'ProductVariant' => [
            'kind' => 'object',
            'properties' => [
                'assets' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Asset',
                    ],
                ],
                'attributes' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Attribute',
                    ],
                ],
                'availability' => [
                    'kind' => 'reference',
                    'ref' => 'ProductVariantAvailability',
                ],
                'id' => [
                    'kind' => 'integer',
                ],
                'images' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Image',
                    ],
                ],
                'isMatchingVariant' => [
                    'kind' => 'boolean',
                ],
                'key' => [
                    'kind' => 'string',
                ],
                'price' => [
                    'kind' => 'reference',
                    'ref' => 'Price',
                ],
                'prices' => [
                    'kind' => 'array',
                    'rules' => [
                        'maxItems' => 100,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Price',
                    ],
                ],
                'recurrencePrices' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Price',
                    ],
                ],
                'scopedPrice' => [
                    'kind' => 'reference',
                    'ref' => 'ScopedPrice',
                ],
                'scopedPriceDiscounted' => [
                    'kind' => 'boolean',
                ],
                'sku' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'id',
            ],
        ],
        'ProductVariantAvailability' => [
            'kind' => 'object',
            'properties' => [
                'availableQuantity' => [
                    'kind' => 'integer',
                ],
                'channels' => [
                    'kind' => 'reference',
                    'ref' => 'ProductVariantChannelAvailabilityMap',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'isOnStock' => [
                    'kind' => 'boolean',
                ],
                'restockableInDays' => [
                    'kind' => 'integer',
                ],
                'version' => [
                    'kind' => 'integer',
                ],
            ],
        ],
        'ProductVariantChannelAvailability' => [
            'kind' => 'object',
            'properties' => [
                'availableQuantity' => [
                    'kind' => 'integer',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'isOnStock' => [
                    'kind' => 'boolean',
                ],
                'restockableInDays' => [
                    'kind' => 'integer',
                ],
                'version' => [
                    'kind' => 'integer',
                ],
            ],
            'required' => [
                'id',
                'version',
            ],
        ],
        'ProductVariantChannelAvailabilityMap' => [
            'kind' => 'object',
            'additional' => [
                'kind' => 'reference',
                'ref' => 'ProductVariantChannelAvailability',
            ],
        ],
        'Quote' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'billingAddress' => [
                            'kind' => 'reference',
                            'ref' => 'Address',
                        ],
                        'businessUnit' => [
                            'kind' => 'reference',
                            'ref' => 'BusinessUnitKeyReference',
                        ],
                        'buyerComment' => [
                            'kind' => 'string',
                        ],
                        'country' => [
                            'kind' => 'reference',
                            'ref' => 'CountryCode',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'customLineItems' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CustomLineItem',
                            ],
                        ],
                        'customer' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerReference',
                        ],
                        'customerGroup' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerGroupReference',
                        ],
                        'directDiscounts' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'DirectDiscount',
                            ],
                        ],
                        'directDiscountsIgnoreCartDiscounts' => [
                            'kind' => 'boolean',
                        ],
                        'inventoryMode' => [
                            'kind' => 'reference',
                            'ref' => 'InventoryMode',
                        ],
                        'itemShippingAddresses' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Address',
                            ],
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'lineItems' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'LineItem',
                            ],
                        ],
                        'paymentInfo' => [
                            'kind' => 'reference',
                            'ref' => 'PaymentInfo',
                        ],
                        'priceRoundingMode' => [
                            'kind' => 'reference',
                            'ref' => 'RoundingMode',
                        ],
                        'purchaseOrderNumber' => [
                            'kind' => 'string',
                        ],
                        'quoteRequest' => [
                            'kind' => 'reference',
                            'ref' => 'QuoteRequestReference',
                        ],
                        'quoteState' => [
                            'kind' => 'reference',
                            'ref' => 'QuoteState',
                        ],
                        'sellerComment' => [
                            'kind' => 'string',
                        ],
                        'shippingAddress' => [
                            'kind' => 'reference',
                            'ref' => 'Address',
                        ],
                        'shippingInfo' => [
                            'kind' => 'reference',
                            'ref' => 'ShippingInfo',
                        ],
                        'shippingRateInput' => [
                            'kind' => 'reference',
                            'ref' => 'ShippingRateInput',
                        ],
                        'stagedQuote' => [
                            'kind' => 'reference',
                            'ref' => 'StagedQuoteReference',
                        ],
                        'state' => [
                            'kind' => 'reference',
                            'ref' => 'StateReference',
                        ],
                        'store' => [
                            'kind' => 'reference',
                            'ref' => 'StoreKeyReference',
                        ],
                        'taxCalculationMode' => [
                            'kind' => 'reference',
                            'ref' => 'TaxCalculationMode',
                        ],
                        'taxMode' => [
                            'kind' => 'reference',
                            'ref' => 'TaxMode',
                        ],
                        'taxRoundingMode' => [
                            'kind' => 'reference',
                            'ref' => 'RoundingMode',
                        ],
                        'taxedPrice' => [
                            'kind' => 'reference',
                            'ref' => 'TaxedPrice',
                        ],
                        'totalPrice' => [
                            'kind' => 'reference',
                            'ref' => 'TypedMoney',
                        ],
                        'validTo' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'customLineItems',
                        'lineItems',
                        'priceRoundingMode',
                        'quoteRequest',
                        'quoteState',
                        'stagedQuote',
                        'taxCalculationMode',
                        'taxMode',
                        'taxRoundingMode',
                        'totalPrice',
                    ],
                ],
            ],
        ],
        'QuoteReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'Quote',
                        ],
                    ],
                ],
            ],
        ],
        'QuoteRequest' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'billingAddress' => [
                            'kind' => 'reference',
                            'ref' => 'Address',
                        ],
                        'businessUnit' => [
                            'kind' => 'reference',
                            'ref' => 'BusinessUnitKeyReference',
                        ],
                        'cart' => [
                            'kind' => 'reference',
                            'ref' => 'CartReference',
                        ],
                        'comment' => [
                            'kind' => 'string',
                        ],
                        'country' => [
                            'kind' => 'reference',
                            'ref' => 'CountryCode',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'customLineItems' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CustomLineItem',
                            ],
                        ],
                        'customer' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerReference',
                        ],
                        'customerGroup' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerGroupReference',
                        ],
                        'directDiscounts' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'DirectDiscount',
                            ],
                        ],
                        'directDiscountsIgnoreCartDiscounts' => [
                            'kind' => 'boolean',
                        ],
                        'inventoryMode' => [
                            'kind' => 'reference',
                            'ref' => 'InventoryMode',
                        ],
                        'itemShippingAddresses' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Address',
                            ],
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'lineItems' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'LineItem',
                            ],
                        ],
                        'paymentInfo' => [
                            'kind' => 'reference',
                            'ref' => 'PaymentInfo',
                        ],
                        'priceRoundingMode' => [
                            'kind' => 'reference',
                            'ref' => 'RoundingMode',
                        ],
                        'purchaseOrderNumber' => [
                            'kind' => 'string',
                        ],
                        'quoteRequestState' => [
                            'kind' => 'reference',
                            'ref' => 'QuoteRequestState',
                        ],
                        'shippingAddress' => [
                            'kind' => 'reference',
                            'ref' => 'Address',
                        ],
                        'shippingInfo' => [
                            'kind' => 'reference',
                            'ref' => 'ShippingInfo',
                        ],
                        'shippingRateInput' => [
                            'kind' => 'reference',
                            'ref' => 'ShippingRateInput',
                        ],
                        'state' => [
                            'kind' => 'reference',
                            'ref' => 'StateReference',
                        ],
                        'store' => [
                            'kind' => 'reference',
                            'ref' => 'StoreKeyReference',
                        ],
                        'taxCalculationMode' => [
                            'kind' => 'reference',
                            'ref' => 'TaxCalculationMode',
                        ],
                        'taxMode' => [
                            'kind' => 'reference',
                            'ref' => 'TaxMode',
                        ],
                        'taxRoundingMode' => [
                            'kind' => 'reference',
                            'ref' => 'RoundingMode',
                        ],
                        'taxedPrice' => [
                            'kind' => 'reference',
                            'ref' => 'TaxedPrice',
                        ],
                        'totalPrice' => [
                            'kind' => 'reference',
                            'ref' => 'TypedMoney',
                        ],
                    ],
                    'required' => [
                        'customLineItems',
                        'customer',
                        'lineItems',
                        'priceRoundingMode',
                        'quoteRequestState',
                        'taxCalculationMode',
                        'taxMode',
                        'taxRoundingMode',
                        'totalPrice',
                    ],
                ],
            ],
        ],
        'QuoteRequestReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'QuoteRequest',
                        ],
                    ],
                ],
            ],
        ],
        'QuoteRequestState' => [
            'kind' => 'string',
            'enum' => [
                'Accepted',
                'Cancelled',
                'Closed',
                'Rejected',
                'Submitted',
            ],
        ],
        'QuoteState' => [
            'kind' => 'string',
            'enum' => [
                'Accepted',
                'Declined',
                'DeclinedForRenegotiation',
                'Pending',
                'RenegotiationAddressed',
                'Withdrawn',
            ],
        ],
        'RecurrencePolicy' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'description' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'key' => [
                            'kind' => 'string',
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'minDaysBetweenOrders' => [
                            'kind' => 'integer',
                            'rules' => [
                                'minimum' => 1,
                                'format' => 'int32',
                            ],
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'schedule' => [
                            'kind' => 'reference',
                            'ref' => 'RecurrencePolicySchedule',
                        ],
                    ],
                    'required' => [
                        'key',
                        'schedule',
                    ],
                ],
            ],
        ],
        'RecurrencePolicyReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'RecurrencePolicy',
                        ],
                    ],
                ],
            ],
        ],
        'RecurrencePolicySchedule' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'RecurringOrder' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'businessUnit' => [
                            'kind' => 'reference',
                            'ref' => 'BusinessUnitKeyReference',
                        ],
                        'cart' => [
                            'kind' => 'reference',
                            'ref' => 'CartReference',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'customer' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerReference',
                        ],
                        'customerEmail' => [
                            'kind' => 'string',
                        ],
                        'expiresAt' => [
                            'kind' => 'string',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'lastOrderAt' => [
                            'kind' => 'string',
                        ],
                        'nextOrderAt' => [
                            'kind' => 'string',
                        ],
                        'originOrder' => [
                            'kind' => 'reference',
                            'ref' => 'OrderReference',
                        ],
                        'recurringOrderState' => [
                            'kind' => 'reference',
                            'ref' => 'RecurringOrderState',
                        ],
                        'resumesAt' => [
                            'kind' => 'string',
                        ],
                        'schedule' => [
                            'kind' => 'reference',
                            'ref' => 'RecurrencePolicySchedule',
                        ],
                        'skipConfiguration' => [
                            'kind' => 'reference',
                            'ref' => 'SkipConfiguration',
                        ],
                        'startsAt' => [
                            'kind' => 'string',
                        ],
                        'state' => [
                            'kind' => 'reference',
                            'ref' => 'StateReference',
                        ],
                        'store' => [
                            'kind' => 'reference',
                            'ref' => 'StoreKeyReference',
                        ],
                    ],
                    'required' => [
                        'cart',
                        'originOrder',
                        'recurringOrderState',
                        'schedule',
                        'startsAt',
                    ],
                ],
            ],
        ],
        'RecurringOrderReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'RecurringOrder',
                        ],
                    ],
                ],
            ],
        ],
        'RecurringOrderScope' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'RecurringOrderState' => [
            'kind' => 'string',
            'enum' => [
                'Active',
                'Canceled',
                'Expired',
                'Failed',
                'Paused',
            ],
        ],
        'RecurringPaymentAllocation' => [
            'kind' => 'object',
            'properties' => [
                'allocation' => [
                    'kind' => 'reference',
                    'ref' => 'Allocation',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'paymentMethod' => [
                    'kind' => 'reference',
                    'ref' => 'PaymentMethodReference',
                ],
            ],
            'required' => [
                'allocation',
                'id',
                'paymentMethod',
            ],
        ],
        'RecurringPaymentConfiguration' => [
            'kind' => 'object',
            'properties' => [
                'paymentAllocations' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'RecurringPaymentAllocation',
                    ],
                ],
                'paymentStrategy' => [
                    'kind' => 'reference',
                    'ref' => 'PaymentStrategy',
                ],
            ],
            'required' => [
                'paymentAllocations',
                'paymentStrategy',
            ],
        ],
        'Reference' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'string',
                ],
                'typeId' => [
                    'kind' => 'reference',
                    'ref' => 'ReferenceTypeId',
                ],
            ],
            'required' => [
                'id',
                'typeId',
            ],
        ],
        'ReferenceTypeId' => [
            'kind' => 'string',
            'enum' => [
                'approval-flow',
                'approval-rule',
                'associate-role',
                'attribute-group',
                'business-unit',
                'cart',
                'cart-discount',
                'category',
                'channel',
                'customer',
                'customer-email-token',
                'customer-group',
                'customer-password-token',
                'direct-discount',
                'discount-code',
                'discount-group',
                'extension',
                'inventory-entry',
                'key-value-document',
                'mcp-server',
                'order',
                'order-edit',
                'payment',
                'payment-method',
                'product',
                'product-discount',
                'product-price',
                'product-selection',
                'product-tailoring',
                'product-type',
                'quote',
                'quote-request',
                'recurrence-policy',
                'recurring-order',
                'reservation',
                'review',
                'shipping-method',
                'shopping-list',
                'staged-quote',
                'standalone-price',
                'state',
                'store',
                'subscription',
                'tax-category',
                'type',
                'variant',
                'zone',
            ],
        ],
        'Reservation' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'expiresAt' => [
                            'kind' => 'string',
                        ],
                        'inventoryEntry' => [
                            'kind' => 'reference',
                            'ref' => 'InventoryEntryReference',
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'lineItemId' => [
                            'kind' => 'string',
                        ],
                        'owner' => [
                            'kind' => 'reference',
                            'ref' => 'Reference',
                        ],
                        'quantity' => [
                            'kind' => 'integer',
                        ],
                        'state' => [
                            'kind' => 'reference',
                            'ref' => 'ReservationState',
                        ],
                    ],
                    'required' => [
                        'expiresAt',
                        'inventoryEntry',
                        'lineItemId',
                        'owner',
                        'quantity',
                        'state',
                    ],
                ],
            ],
        ],
        'ReservationReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'Reservation',
                        ],
                    ],
                ],
            ],
        ],
        'ReservationState' => [
            'kind' => 'string',
            'enum' => [
                'Committed',
                'Created',
                'Expired',
                'Released',
                'Updated',
            ],
        ],
        'ResourceTypeId' => [
            'kind' => 'string',
            'enum' => [
                'address',
                'approval-flow',
                'approval-rule',
                'asset',
                'associate-role',
                'business-unit',
                'cart-discount',
                'category',
                'channel',
                'custom-line-item',
                'customer',
                'customer-group',
                'discount-code',
                'inventory-entry',
                'line-item',
                'order',
                'order-delivery',
                'order-edit',
                'order-parcel',
                'order-return-item',
                'payment',
                'payment-interface-interaction',
                'payment-method',
                'payment-method-info',
                'product-price',
                'product-selection',
                'product-tailoring',
                'quote',
                'recurring-order',
                'reservation',
                'review',
                'shipping',
                'shipping-method',
                'shopping-list',
                'shopping-list-text-line-item',
                'standalone-price',
                'store',
                'transaction',
            ],
        ],
        'ReturnInfo' => [
            'kind' => 'object',
            'properties' => [
                'items' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'ReturnItem',
                    ],
                ],
                'returnDate' => [
                    'kind' => 'string',
                ],
                'returnTrackingId' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'items',
            ],
        ],
        'ReturnItem' => [
            'kind' => 'object',
            'properties' => [
                'comment' => [
                    'kind' => 'string',
                ],
                'createdAt' => [
                    'kind' => 'string',
                ],
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'key' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 256,
                        'pattern' => '^[a-zA-Z0-9_-]',
                    ],
                ],
                'lastModifiedAt' => [
                    'kind' => 'string',
                ],
                'paymentState' => [
                    'kind' => 'reference',
                    'ref' => 'ReturnPaymentState',
                ],
                'quantity' => [
                    'kind' => 'integer',
                ],
                'shipmentState' => [
                    'kind' => 'reference',
                    'ref' => 'ReturnShipmentState',
                ],
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'createdAt',
                'id',
                'lastModifiedAt',
                'paymentState',
                'quantity',
                'shipmentState',
                'type',
            ],
        ],
        'ReturnPaymentState' => [
            'kind' => 'string',
            'enum' => [
                'Initial',
                'NonRefundable',
                'NotRefunded',
                'Refunded',
            ],
        ],
        'ReturnShipmentState' => [
            'kind' => 'string',
            'enum' => [
                'Advised',
                'BackInStock',
                'Returned',
                'Unusable',
            ],
        ],
        'ReviewRatingStatistics' => [
            'kind' => 'object',
            'properties' => [
                'averageRating' => [
                    'kind' => 'number',
                ],
                'count' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => 0,
                    ],
                ],
                'highestRating' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => -100,
                        'maximum' => 100,
                        'format' => 'int32',
                    ],
                ],
                'lowestRating' => [
                    'kind' => 'integer',
                    'rules' => [
                        'minimum' => -100,
                        'maximum' => 100,
                        'format' => 'int32',
                    ],
                ],
                'ratingsDistribution' => [
                    'kind' => 'object',
                ],
            ],
            'required' => [
                'averageRating',
                'count',
                'highestRating',
                'lowestRating',
                'ratingsDistribution',
            ],
        ],
        'RoundingMode' => [
            'kind' => 'string',
            'enum' => [
                'HalfDown',
                'HalfEven',
                'HalfUp',
            ],
        ],
        'ScopedPrice' => [
            'kind' => 'object',
            'properties' => [
                'channel' => [
                    'kind' => 'reference',
                    'ref' => 'ChannelReference',
                ],
                'country' => [
                    'kind' => 'reference',
                    'ref' => 'CountryCode',
                ],
                'currentValue' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'customerGroup' => [
                    'kind' => 'reference',
                    'ref' => 'CustomerGroupReference',
                ],
                'discounted' => [
                    'kind' => 'reference',
                    'ref' => 'DiscountedPrice',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'validFrom' => [
                    'kind' => 'string',
                ],
                'validUntil' => [
                    'kind' => 'string',
                ],
                'value' => [
                    'kind' => 'reference',
                    'ref' => 'TypedMoney',
                ],
            ],
            'required' => [
                'currentValue',
                'id',
                'value',
            ],
        ],
        'ShipmentState' => [
            'kind' => 'string',
            'enum' => [
                'Backorder',
                'Canceled',
                'Delayed',
                'Delivered',
                'Partial',
                'Pending',
                'Ready',
                'Shipped',
            ],
        ],
        'Shipping' => [
            'kind' => 'object',
            'properties' => [
                'shippingAddress' => [
                    'kind' => 'reference',
                    'ref' => 'Address',
                ],
                'shippingCustomFields' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'shippingInfo' => [
                    'kind' => 'reference',
                    'ref' => 'ShippingInfo',
                ],
                'shippingKey' => [
                    'kind' => 'string',
                ],
                'shippingRateInput' => [
                    'kind' => 'reference',
                    'ref' => 'ShippingRateInput',
                ],
            ],
            'required' => [
                'shippingAddress',
                'shippingInfo',
                'shippingKey',
            ],
        ],
        'ShippingInfo' => [
            'kind' => 'object',
            'properties' => [
                'deliveries' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Delivery',
                    ],
                ],
                'discountedPrice' => [
                    'kind' => 'reference',
                    'ref' => 'DiscountedLineItemPrice',
                ],
                'estimatedDelivery' => [
                    'kind' => 'reference',
                    'ref' => 'EstimatedDelivery',
                ],
                'price' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'shippingMethod' => [
                    'kind' => 'reference',
                    'ref' => 'ShippingMethodReference',
                ],
                'shippingMethodName' => [
                    'kind' => 'string',
                ],
                'shippingMethodState' => [
                    'kind' => 'reference',
                    'ref' => 'ShippingMethodState',
                ],
                'shippingRate' => [
                    'kind' => 'reference',
                    'ref' => 'ShippingRate',
                ],
                'taxCategory' => [
                    'kind' => 'reference',
                    'ref' => 'TaxCategoryReference',
                ],
                'taxRate' => [
                    'kind' => 'reference',
                    'ref' => 'TaxRate',
                ],
                'taxedPrice' => [
                    'kind' => 'reference',
                    'ref' => 'TaxedItemPrice',
                ],
            ],
            'required' => [
                'price',
                'shippingMethodName',
                'shippingMethodState',
                'shippingRate',
            ],
        ],
        'ShippingMethod' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'active' => [
                            'kind' => 'boolean',
                        ],
                        'carrier' => [
                            'kind' => 'string',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'description' => [
                            'kind' => 'string',
                        ],
                        'isDefault' => [
                            'kind' => 'boolean',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'localizedDescription' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'localizedName' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'name' => [
                            'kind' => 'string',
                        ],
                        'predicate' => [
                            'kind' => 'string',
                        ],
                        'stores' => [
                            'kind' => 'array',
                            'rules' => [
                                'maxItems' => 100,
                            ],
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'StoreKeyReference',
                            ],
                        ],
                        'taxCategory' => [
                            'kind' => 'reference',
                            'ref' => 'TaxCategoryReference',
                        ],
                        'zoneRates' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'ZoneRate',
                            ],
                        ],
                    ],
                    'required' => [
                        'active',
                        'isDefault',
                        'name',
                        'stores',
                        'taxCategory',
                        'zoneRates',
                    ],
                ],
            ],
        ],
        'ShippingMethodReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'ShippingMethod',
                        ],
                    ],
                ],
            ],
        ],
        'ShippingMethodState' => [
            'kind' => 'string',
            'enum' => [
                'DoesNotMatchCart',
                'MatchesCart',
            ],
        ],
        'ShippingRate' => [
            'kind' => 'object',
            'properties' => [
                'freeAbove' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'isMatching' => [
                    'kind' => 'boolean',
                ],
                'price' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'tiers' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'ShippingRatePriceTier',
                    ],
                ],
            ],
            'required' => [
                'price',
                'tiers',
            ],
        ],
        'ShippingRateInput' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'ShippingRatePriceTier' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'reference',
                    'ref' => 'ShippingRateTierType',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'ShippingRateTierType' => [
            'kind' => 'string',
            'enum' => [
                'CartClassification',
                'CartScore',
                'CartValue',
            ],
        ],
        'SkipConfiguration' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'type',
            ],
        ],
        'StagedQuote' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'businessUnit' => [
                            'kind' => 'reference',
                            'ref' => 'BusinessUnitKeyReference',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'custom' => [
                            'kind' => 'reference',
                            'ref' => 'CustomFields',
                        ],
                        'customer' => [
                            'kind' => 'reference',
                            'ref' => 'CustomerReference',
                        ],
                        'key' => [
                            'kind' => 'string',
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'purchaseOrderNumber' => [
                            'kind' => 'string',
                        ],
                        'quotationCart' => [
                            'kind' => 'reference',
                            'ref' => 'CartReference',
                        ],
                        'quoteRequest' => [
                            'kind' => 'reference',
                            'ref' => 'QuoteRequestReference',
                        ],
                        'sellerComment' => [
                            'kind' => 'string',
                        ],
                        'stagedQuoteState' => [
                            'kind' => 'reference',
                            'ref' => 'StagedQuoteState',
                        ],
                        'state' => [
                            'kind' => 'reference',
                            'ref' => 'StateReference',
                        ],
                        'store' => [
                            'kind' => 'reference',
                            'ref' => 'StoreKeyReference',
                        ],
                        'validTo' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'quotationCart',
                        'quoteRequest',
                        'stagedQuoteState',
                    ],
                ],
            ],
        ],
        'StagedQuoteReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'StagedQuote',
                        ],
                    ],
                ],
            ],
        ],
        'StagedQuoteState' => [
            'kind' => 'string',
            'enum' => [
                'Closed',
                'InProgress',
                'Sent',
            ],
        ],
        'State' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'builtIn' => [
                            'kind' => 'boolean',
                        ],
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'description' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'initial' => [
                            'kind' => 'boolean',
                        ],
                        'key' => [
                            'kind' => 'string',
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'roles' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'StateRoleEnum',
                            ],
                        ],
                        'transitions' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'StateReference',
                            ],
                        ],
                        'type' => [
                            'kind' => 'reference',
                            'ref' => 'StateTypeEnum',
                        ],
                    ],
                    'required' => [
                        'builtIn',
                        'initial',
                        'key',
                        'type',
                    ],
                ],
            ],
        ],
        'StateReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'State',
                        ],
                    ],
                ],
            ],
        ],
        'StateRoleEnum' => [
            'kind' => 'string',
            'enum' => [
                'Return',
                'ReviewIncludedInStatistics',
            ],
        ],
        'StateTypeEnum' => [
            'kind' => 'string',
            'enum' => [
                'LineItemState',
                'OrderState',
                'PaymentState',
                'ProductState',
                'QuoteRequestState',
                'QuoteState',
                'RecurringOrderState',
                'ReviewState',
                'StagedQuoteState',
            ],
        ],
        'StoreKeyReference' => [
            'kind' => 'object',
            'properties' => [
                'key' => [
                    'kind' => 'string',
                ],
                'typeId' => [
                    'kind' => 'reference',
                    'ref' => 'ReferenceTypeId',
                ],
            ],
            'required' => [
                'key',
                'typeId',
            ],
        ],
        'SubRate' => [
            'kind' => 'object',
            'properties' => [
                'amount' => [
                    'kind' => 'number',
                    'rules' => [
                        'minimum' => 0,
                        'maximum' => 1,
                    ],
                ],
                'name' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'amount',
                'name',
            ],
        ],
        'SyncInfo' => [
            'kind' => 'object',
            'properties' => [
                'channel' => [
                    'kind' => 'reference',
                    'ref' => 'ChannelReference',
                ],
                'externalId' => [
                    'kind' => 'string',
                ],
                'syncedAt' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'channel',
                'syncedAt',
            ],
        ],
        'TaxCalculationMode' => [
            'kind' => 'string',
            'enum' => [
                'LineItemLevel',
                'UnitPriceLevel',
            ],
        ],
        'TaxCategory' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'description' => [
                            'kind' => 'string',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'name' => [
                            'kind' => 'string',
                        ],
                        'rates' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'TaxRate',
                            ],
                        ],
                    ],
                    'required' => [
                        'name',
                        'rates',
                    ],
                ],
            ],
        ],
        'TaxCategoryReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'TaxCategory',
                        ],
                    ],
                ],
            ],
        ],
        'TaxMode' => [
            'kind' => 'string',
            'enum' => [
                'Disabled',
                'External',
                'ExternalAmount',
                'Platform',
            ],
        ],
        'TaxPortion' => [
            'kind' => 'object',
            'properties' => [
                'amount' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'name' => [
                    'kind' => 'string',
                ],
                'rate' => [
                    'kind' => 'number',
                    'rules' => [
                        'minimum' => 0,
                        'maximum' => 1,
                    ],
                ],
            ],
            'required' => [
                'amount',
                'rate',
            ],
        ],
        'TaxRate' => [
            'kind' => 'object',
            'properties' => [
                'amount' => [
                    'kind' => 'number',
                    'rules' => [
                        'minimum' => 0,
                        'maximum' => 1,
                    ],
                ],
                'country' => [
                    'kind' => 'reference',
                    'ref' => 'CountryCode',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'includedInPrice' => [
                    'kind' => 'boolean',
                ],
                'key' => [
                    'kind' => 'string',
                    'rules' => [
                        'minLength' => 2,
                        'maxLength' => 256,
                        'pattern' => '^[a-zA-Z0-9_-]',
                    ],
                ],
                'name' => [
                    'kind' => 'string',
                ],
                'state' => [
                    'kind' => 'string',
                ],
                'subRates' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'SubRate',
                    ],
                ],
                'taxRoundingTarget' => [
                    'kind' => 'string',
                    'enum' => [
                        'Net',
                        'Tax',
                    ],
                ],
            ],
            'required' => [
                'amount',
                'country',
                'includedInPrice',
                'name',
            ],
        ],
        'TaxedItemPrice' => [
            'kind' => 'object',
            'properties' => [
                'taxPortions' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'TaxPortion',
                    ],
                ],
                'totalGross' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'totalNet' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'totalTax' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
            ],
            'required' => [
                'taxPortions',
                'totalGross',
                'totalNet',
            ],
        ],
        'TaxedPrice' => [
            'kind' => 'object',
            'properties' => [
                'taxPortions' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'TaxPortion',
                    ],
                ],
                'totalGross' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'totalNet' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'totalTax' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
            ],
            'required' => [
                'taxPortions',
                'totalGross',
                'totalNet',
            ],
        ],
        'TextInputHint' => [
            'kind' => 'string',
            'enum' => [
                'MultiLine',
                'SingleLine',
            ],
        ],
        'TrackingData' => [
            'kind' => 'object',
            'properties' => [
                'carrier' => [
                    'kind' => 'string',
                ],
                'isReturn' => [
                    'kind' => 'boolean',
                ],
                'provider' => [
                    'kind' => 'string',
                ],
                'providerTransaction' => [
                    'kind' => 'string',
                ],
                'trackingId' => [
                    'kind' => 'string',
                ],
            ],
        ],
        'Transaction' => [
            'kind' => 'object',
            'properties' => [
                'amount' => [
                    'kind' => 'reference',
                    'ref' => 'CentPrecisionMoney',
                ],
                'custom' => [
                    'kind' => 'reference',
                    'ref' => 'CustomFields',
                ],
                'id' => [
                    'kind' => 'string',
                ],
                'interactionId' => [
                    'kind' => 'string',
                ],
                'interfaceId' => [
                    'kind' => 'string',
                ],
                'state' => [
                    'kind' => 'reference',
                    'ref' => 'TransactionState',
                ],
                'timestamp' => [
                    'kind' => 'string',
                ],
                'type' => [
                    'kind' => 'reference',
                    'ref' => 'TransactionType',
                ],
            ],
            'required' => [
                'amount',
                'id',
                'state',
                'type',
            ],
        ],
        'TransactionState' => [
            'kind' => 'string',
            'enum' => [
                'Failure',
                'Initial',
                'Pending',
                'Success',
            ],
        ],
        'TransactionType' => [
            'kind' => 'string',
            'enum' => [
                'Authorization',
                'CancelAuthorization',
                'Charge',
                'Chargeback',
                'Refund',
            ],
        ],
        'Type' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'description' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'fieldDefinitions' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'FieldDefinition',
                            ],
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'resourceTypeIds' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'ResourceTypeId',
                            ],
                        ],
                    ],
                    'required' => [
                        'fieldDefinitions',
                        'key',
                        'name',
                        'resourceTypeIds',
                    ],
                ],
            ],
        ],
        'TypeReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'Type',
                        ],
                    ],
                ],
            ],
        ],
        'TypedMoney' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Money',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'fractionDigits' => [
                            'kind' => 'integer',
                            'rules' => [
                                'maximum' => 20,
                                'format' => 'int32',
                            ],
                        ],
                        'type' => [
                            'kind' => 'reference',
                            'ref' => 'MoneyType',
                        ],
                    ],
                    'required' => [
                        'fractionDigits',
                        'type',
                    ],
                ],
            ],
        ],
        'WarningObject' => [
            'kind' => 'object',
            'properties' => [
                'code' => [
                    'kind' => 'string',
                ],
                'message' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'code',
                'message',
            ],
        ],
        'Zone' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'createdBy' => [
                            'kind' => 'reference',
                            'ref' => 'CreatedBy',
                        ],
                        'description' => [
                            'kind' => 'string',
                        ],
                        'key' => [
                            'kind' => 'string',
                            'rules' => [
                                'minLength' => 2,
                                'maxLength' => 256,
                                'pattern' => '^[A-Za-z0-9_-]+$',
                            ],
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'locations' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Location',
                            ],
                        ],
                        'name' => [
                            'kind' => 'string',
                        ],
                    ],
                    'required' => [
                        'locations',
                        'name',
                    ],
                ],
            ],
        ],
        'ZoneRate' => [
            'kind' => 'object',
            'properties' => [
                'shippingRates' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'ShippingRate',
                    ],
                ],
                'zone' => [
                    'kind' => 'reference',
                    'ref' => 'ZoneReference',
                ],
            ],
            'required' => [
                'shippingRates',
                'zone',
            ],
        ],
        'ZoneReference' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'Reference',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'obj' => [
                            'kind' => 'reference',
                            'ref' => 'Zone',
                        ],
                    ],
                ],
            ],
        ],
    ];
}
