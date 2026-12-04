<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review;

final class TargetDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\CommercetoolsSDK\DTOs\Product\Reference::class, \CommercetoolsSDK\DTOs\Channel\Reference::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'ProductReference',
        ],
        [
            'kind' => 'reference',
            'ref' => 'ChannelReference',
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
        'Category' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'BaseResource',
                ],
                [
                    'kind' => 'object',
                    'properties' => [
                        'ancestors' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'CategoryReference',
                            ],
                        ],
                        'assets' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'Asset',
                            ],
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
                        'externalId' => [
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
                        'metaDescription' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'metaKeywords' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'metaTitle' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'name' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'orderHint' => [
                            'kind' => 'string',
                        ],
                        'parent' => [
                            'kind' => 'reference',
                            'ref' => 'CategoryReference',
                        ],
                        'slug' => [
                            'kind' => 'reference',
                            'ref' => 'LocalizedString',
                        ],
                        'stores' => [
                            'kind' => 'array',
                            'items' => [
                                'kind' => 'reference',
                                'ref' => 'StoreKeyReference',
                            ],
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
                        'ancestors',
                        'name',
                        'orderHint',
                        'slug',
                        'stores',
                    ],
                ],
            ],
        ],
        'CategoryOrderHints' => [
            'kind' => 'object',
            'additional' => [
                'kind' => 'string',
                'rules' => [
                    'pattern' => '^0\\.[0-9]*[1-9]$',
                ],
            ],
        ],
        'CategoryReference' => [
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
                            'ref' => 'Category',
                        ],
                    ],
                ],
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
        'Locale' => [
            'kind' => 'string',
        ],
        'LocalizedString' => [
            'kind' => 'object',
            'additional' => [
                'kind' => 'string',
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
        'Product' => [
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
                        'key' => [
                            'kind' => 'string',
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'masterData' => [
                            'kind' => 'reference',
                            'ref' => 'ProductCatalogData',
                        ],
                        'priceMode' => [
                            'kind' => 'string',
                            'enum' => [
                                'Embedded',
                                'Standalone',
                            ],
                        ],
                        'productType' => [
                            'kind' => 'reference',
                            'ref' => 'ProductTypeReference',
                        ],
                        'reviewRatingStatistics' => [
                            'kind' => 'reference',
                            'ref' => 'ReviewRatingStatistics',
                        ],
                        'state' => [
                            'kind' => 'reference',
                            'ref' => 'StateReference',
                        ],
                        'taxCategory' => [
                            'kind' => 'reference',
                            'ref' => 'TaxCategoryReference',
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
                        'masterData',
                        'productType',
                    ],
                ],
            ],
        ],
        'ProductCatalogData' => [
            'kind' => 'object',
            'properties' => [
                'current' => [
                    'kind' => 'reference',
                    'ref' => 'ProductData',
                ],
                'hasStagedChanges' => [
                    'kind' => 'boolean',
                ],
                'published' => [
                    'kind' => 'boolean',
                ],
                'staged' => [
                    'kind' => 'reference',
                    'ref' => 'ProductData',
                ],
            ],
            'required' => [
                'current',
                'hasStagedChanges',
                'published',
                'staged',
            ],
        ],
        'ProductData' => [
            'kind' => 'object',
            'properties' => [
                'attributes' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Attribute',
                    ],
                ],
                'categories' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'CategoryReference',
                    ],
                ],
                'categoryOrderHints' => [
                    'kind' => 'reference',
                    'ref' => 'CategoryOrderHints',
                ],
                'defaultVariant' => [
                    'kind' => 'reference',
                    'ref' => 'VariantReference',
                ],
                'description' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'masterVariant' => [
                    'kind' => 'reference',
                    'ref' => 'ProductVariant',
                ],
                'metaDescription' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'metaKeywords' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'metaTitle' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'name' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'searchKeywords' => [
                    'kind' => 'reference',
                    'ref' => 'SearchKeywords',
                ],
                'slug' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
                'variants' => [
                    'kind' => 'array',
                    'rules' => [
                        'maxItems' => 100,
                    ],
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'ProductVariant',
                    ],
                ],
            ],
            'required' => [
                'attributes',
                'categories',
                'masterVariant',
                'name',
                'searchKeywords',
                'slug',
                'variants',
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
        'ProductReference' => [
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
                            'ref' => 'Product',
                        ],
                    ],
                ],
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
        'SearchKeyword' => [
            'kind' => 'object',
            'properties' => [
                'suggestTokenizer' => [
                    'kind' => 'reference',
                    'ref' => 'SuggestTokenizer',
                ],
                'text' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'text',
            ],
        ],
        'SearchKeywords' => [
            'kind' => 'object',
            'additional' => [
                'kind' => 'array',
                'items' => [
                    'kind' => 'reference',
                    'ref' => 'SearchKeyword',
                ],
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
        'SuggestTokenizer' => [
            'kind' => 'object',
            'properties' => [
                'type' => [
                    'kind' => 'string',
                    'enum' => [
                        'custom',
                        'whitespace',
                    ],
                ],
            ],
            'required' => [
                'type',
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
        'TextInputHint' => [
            'kind' => 'string',
            'enum' => [
                'MultiLine',
                'SingleLine',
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
        'Variant' => [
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
                        'current' => [
                            'kind' => 'reference',
                            'ref' => 'VariantData',
                        ],
                        'key' => [
                            'kind' => 'string',
                        ],
                        'lastModifiedBy' => [
                            'kind' => 'reference',
                            'ref' => 'LastModifiedBy',
                        ],
                        'product' => [
                            'kind' => 'reference',
                            'ref' => 'ProductReference',
                        ],
                        'published' => [
                            'kind' => 'boolean',
                        ],
                        'staged' => [
                            'kind' => 'reference',
                            'ref' => 'VariantData',
                        ],
                        'variantId' => [
                            'kind' => 'integer',
                            'rules' => [
                                'format' => 'int32',
                            ],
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
                        'current',
                        'product',
                        'published',
                        'variantId',
                    ],
                ],
            ],
        ],
        'VariantData' => [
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
                'images' => [
                    'kind' => 'array',
                    'items' => [
                        'kind' => 'reference',
                        'ref' => 'Image',
                    ],
                ],
                'sku' => [
                    'kind' => 'string',
                ],
            ],
        ],
        'VariantReference' => [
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
                            'ref' => 'Variant',
                        ],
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
    ];
}
