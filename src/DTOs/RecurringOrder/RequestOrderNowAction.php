<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrder;

final class RequestOrderNowAction extends \CommercetoolsSDK\DTOs\RecurringOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const array VALIDATION = [
        'reason' => [
            'maxLength' => 256,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Note recorded on the resulting [RecurringOrderNowRequested](ctp:api:type:RecurringOrderNowRequestedMessage) Message.
     *
     * If `reason` is longer than 256 characters, an [InvalidInput](ctp:api:type:InvalidInputError) error is returned.
     */
    public string $reason {
        set {
            $this->assigning('reason', $value);
            $this->reason = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reason' => is_string($value) ? $this->reason = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
