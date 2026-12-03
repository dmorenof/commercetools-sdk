<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review;

final class SetTargetAction extends \CommercetoolsSDK\DTOs\Review\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'target',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Review\SetTargetAction\TargetDTO $target;
}
