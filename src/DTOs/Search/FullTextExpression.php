<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

final class FullTextExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'fullText',
    ];

    public \CommercetoolsSDK\DTOs\Search\FullTextValue $fullText;
}
