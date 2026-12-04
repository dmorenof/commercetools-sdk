<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Payment;

final class StatusDraft extends \SDKGenerator\Runtime\DTO
{
    /**
     * External reference that identifies the current status of the Payment.
     */
    public string $interfaceCode;
    /**
     * Text describing the current status of the Payment.
     */
    public string $interfaceText;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $state;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interfaceCode' => is_string($value) ? $this->interfaceCode = $value : parent::assignMember($name, $value),
            'interfaceText' => is_string($value) ? $this->interfaceText = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
