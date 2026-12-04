<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class AnyOfValue extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', 'float', 'string', 'string', 'string', 'bool', \CommercetoolsSDK\DTOs\Attribute\LocalizedEnumValue::class, \CommercetoolsSDK\DTOs\Attribute\PlainEnumValue::class, \CommercetoolsSDK\DTOs\Reference::class, \CommercetoolsSDK\DTOs\Money::class, \CommercetoolsSDK\DTOs\LocalizedString::class, \CommercetoolsSDK\Collections\ValueVariant12Collection::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'string',
        ],
        [
            'kind' => 'number',
        ],
        [
            'kind' => 'string',
        ],
        [
            'kind' => 'string',
        ],
        [
            'kind' => 'string',
        ],
        [
            'kind' => 'boolean',
        ],
        [
            'kind' => 'reference',
            'ref' => 'AttributeLocalizedEnumValue',
        ],
        [
            'kind' => 'reference',
            'ref' => 'AttributePlainEnumValue',
        ],
        [
            'kind' => 'reference',
            'ref' => 'Reference',
        ],
        [
            'kind' => 'reference',
            'ref' => 'Money',
        ],
        [
            'kind' => 'reference',
            'ref' => 'LocalizedString',
        ],
        [
            'kind' => 'array',
            'items' => [
                'kind' => 'reference',
                'ref' => 'Attribute',
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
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
        'AttributeLocalizedEnumValue' => [
            'kind' => 'object',
            'properties' => [
                'key' => [
                    'kind' => 'string',
                ],
                'label' => [
                    'kind' => 'reference',
                    'ref' => 'LocalizedString',
                ],
            ],
            'required' => [
                'key',
                'label',
            ],
        ],
        'AttributePlainEnumValue' => [
            'kind' => 'object',
            'properties' => [
                'key' => [
                    'kind' => 'string',
                ],
                'label' => [
                    'kind' => 'string',
                ],
            ],
            'required' => [
                'key',
                'label',
            ],
        ],
        'CurrencyCode' => [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[A-Z]{3}0?$',
            ],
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
    ];
}
