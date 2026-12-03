<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class SearchFullTextExpression extends \Dmorenof\SdkRuntime\DTO
{
    public const array REQUIRED_FIELDS = [
        'fullText',
    ];

    public \CommercetoolsSDK\DTOs\Order\SearchFullTextValue $fullText;
}
