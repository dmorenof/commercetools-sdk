<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Agent;

enum ResponsesOutputType: string
{
    case Cart = 'Cart';
    case QuoteRequest = 'QuoteRequest';
    case ShoppingList = 'ShoppingList';
}
