<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class AddShoppingListAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'shoppingList',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $distributionChannel;
    public \CommercetoolsSDK\DTOs\ShoppingList\ResourceIdentifier $shoppingList;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $supplyChannel;
}
