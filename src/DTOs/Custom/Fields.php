<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

/**
 * Serves as value of the `custom` field on a resource or data type customized with a [Type](ctp:api:type:Type).
 */
final class Fields extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'fields',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Field\Container $fields;
    public \CommercetoolsSDK\DTOs\Type\Reference $type;
}
