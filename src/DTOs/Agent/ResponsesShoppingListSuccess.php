<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Agent;

final class ResponsesShoppingListSuccess extends \CommercetoolsSDK\DTOs\Agent\ResponsesSuccess
{
    public const array REQUIRED_FIELDS = [
        'entity',
        'entityType',
        'threadId',
    ];

    protected const array VALIDATION = [
        'warnings' => [
            'minItems' => 1,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\ShoppingList $entity;
}
