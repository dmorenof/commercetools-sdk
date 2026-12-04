<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer;

final class SignInResult extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customer',
    ];

    public \CommercetoolsSDK\DTOs\Cart $cart;
    public \CommercetoolsSDK\DTOs\Customer $customer;
}
