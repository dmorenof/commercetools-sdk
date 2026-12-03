<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class InterfaceIdSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Interface ID of the Payment after the [Set InterfaceId](ctp:api:type:PaymentSetInterfaceIdAction) update action.
     */
    public string $interfaceId;
    /**
     * Interface ID of the Payment before the [Set InterfaceId](ctp:api:type:PaymentSetInterfaceIdAction) update action.
     */
    public string $oldInterfaceId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interfaceId' => is_string($value) ? $this->interfaceId = $value : parent::assignMember($name, $value),
            'oldInterfaceId' => is_string($value) ? $this->oldInterfaceId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
