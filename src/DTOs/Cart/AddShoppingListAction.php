<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class AddShoppingListAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'shoppingList',
    ];

    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $distributionChannel;
    public \CommercetoolsSDK\DTOs\ShoppingList\ResourceIdentifier $shoppingList;
    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $supplyChannel;
}
