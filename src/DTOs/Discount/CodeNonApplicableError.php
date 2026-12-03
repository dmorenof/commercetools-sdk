<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class CodeNonApplicableError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];

    /**
     * Discount Code passed to the Cart.
     */
    public string $discountCode;
    /**
     * Unique identifier of the Discount Code.
     */
    public string $discountCodeId;
    /**
     * `"DoesNotExist"` or `"TimeRangeNonApplicable"`
     */
    public string $reason;
    /**
     * Date and time (UTC) from which the Discount Code is valid.
     * Format: date-time
     */
    public string $validFrom;
    /**
     * Date and time (UTC) until which the Discount Code is valid.
     * Format: date-time
     */
    public string $validUntil;
    /**
     * Date and time (UTC) the Discount Code validity check was last performed.
     * Format: date-time
     */
    public string $validityCheckTime;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discountCode' => is_string($value) ? $this->discountCode = $value : parent::assignMember($name, $value),
            'discountCodeId' => is_string($value) ? $this->discountCodeId = $value : parent::assignMember($name, $value),
            'reason' => is_string($value) ? $this->reason = $value : parent::assignMember($name, $value),
            'validFrom' => is_string($value) ? $this->validFrom = $value : parent::assignMember($name, $value),
            'validUntil' => is_string($value) ? $this->validUntil = $value : parent::assignMember($name, $value),
            'validityCheckTime' => is_string($value) ? $this->validityCheckTime = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
