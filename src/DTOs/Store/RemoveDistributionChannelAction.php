<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Store;

final class RemoveDistributionChannelAction extends \CommercetoolsSDK\DTOs\Store\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'distributionChannel',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier $distributionChannel;
}
