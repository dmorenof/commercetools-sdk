<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetShippingRateInputAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    public \CommercetoolsSDK\DTOs\ShippingRateInputDraft $shippingRateInput;
}
