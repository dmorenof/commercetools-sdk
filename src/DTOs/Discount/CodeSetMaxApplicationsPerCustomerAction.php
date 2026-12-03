<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class CodeSetMaxApplicationsPerCustomerAction extends \CommercetoolsSDK\DTOs\Discount\CodeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     *
     * If omitted, any existing value is removed and the DiscountCode can be applied any number of times.
     *
     * Each use also counts toward the `maxApplications` limit.
     *
     * This field does not limit discount applications for Orders created from a [Recurring Order](ctp:api:type:RecurringOrder).
     * Format: int64
     */
    public int $maxApplicationsPerCustomer;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'maxApplicationsPerCustomer' => is_int($value) ? $this->maxApplicationsPerCustomer = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
