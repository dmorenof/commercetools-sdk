<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class EditAddStagedActionAction extends \CommercetoolsSDK\DTOs\Order\EditUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'stagedAction',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction $stagedAction;
}
