<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Extension;

final class SetTimeoutInMsAction extends \CommercetoolsSDK\DTOs\Extension\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'timeoutInMs' => [
            'maximum' => 10000,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * If no timeout is provided, the default value is used for all [types of Extensions](ctp:api:type:ExtensionResourceTypeId).
     * We recommend keeping the timeout as low as possible to avoid performance issues.
     *
     * The limit of 10000 ms (10 seconds) can be increased per Project after we review the performance impact.
     * Please contact the [commercetools support team](https://support.commercetools.com) and provide the Region, Project key, and use case.
     */
    public int $timeoutInMs {
        set {
            $this->assigning('timeoutInMs', $value);
            $this->timeoutInMs = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'timeoutInMs' => is_int($value) ? $this->timeoutInMs = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
