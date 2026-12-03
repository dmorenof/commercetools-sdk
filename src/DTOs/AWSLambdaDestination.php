<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class AWSLambdaDestination extends \CommercetoolsSDK\DTOs\Extension\Destination
{
    public const array REQUIRED_FIELDS = [
        'accessKey',
        'accessSecret',
        'arn',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Partially hidden on retrieval for security reasons.
     */
    public string $accessKey;
    /**
     * Partially hidden on retrieval for security reasons.
     */
    public string $accessSecret;
    /**
     * Amazon Resource Name (ARN) of the Lambda function in the format `arn:aws:lambda:<region>:<accountid>:function:<functionName>`. Use the format `arn:aws:lambda:<region>:<accountid>:function:<functionName>:<functionAlias/version>` to point to a specific version of the function.
     */
    public string $arn;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accessKey' => is_string($value) ? $this->accessKey = $value : parent::assignMember($name, $value),
            'accessSecret' => is_string($value) ? $this->accessSecret = $value : parent::assignMember($name, $value),
            'arn' => is_string($value) ? $this->arn = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
