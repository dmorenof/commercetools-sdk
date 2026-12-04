<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review\SetTargetAction;

final class TargetDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\CommercetoolsSDK\DTOs\Product\ResourceIdentifier::class, \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier::class];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'reference',
            'ref' => 'ProductResourceIdentifier',
        ],
        [
            'kind' => 'reference',
            'ref' => 'ChannelResourceIdentifier',
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [
        'ChannelResourceIdentifier' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'ResourceIdentifier',
                ],
                [
                    'kind' => 'object',
                ],
            ],
        ],
        'ProductResourceIdentifier' => [
            'kind' => 'allOf',
            'branches' => [
                [
                    'kind' => 'reference',
                    'ref' => 'ResourceIdentifier',
                ],
                [
                    'kind' => 'object',
                ],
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
        'ResourceIdentifier' => [
            'kind' => 'object',
            'properties' => [
                'id' => [
                    'kind' => 'string',
                ],
                'key' => [
                    'kind' => 'string',
                ],
                'typeId' => [
                    'kind' => 'reference',
                    'ref' => 'ReferenceTypeId',
                ],
            ],
        ],
    ];
}
