<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * These objects represent information about which [API Client](/api/projects/api-clients) created or modified a resource. For more information, see [Client Logging](/api/general-concepts#client-logging).
 */
class ClientLogging extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'externalUserId' => [
            'maxLength' => 128,
        ],
    ];

    /**
     * Indicates that the resource was modified during an [anonymous session](ctp:api:type:AnonymousSession) with the logged ID.
     */
    public string $anonymousId;
    public \CommercetoolsSDK\DTOs\Customer\Reference $associate;
    /**
     * `id` of the [API Client](ctp:api:type:ApiClient) which created the resource.
     */
    public string $clientId;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    /**
     * [External user ID](/api/general-concepts#external-user-ids) provided by `X-External-User-ID` HTTP Header.
     */
    public string $externalUserId {
        set {
            $this->assigning('externalUserId', $value);
            $this->externalUserId = $value;
        }
    }
    /**
     * If `true`, the resource was created or modified by an internal process or the [Merchant Center](/merchant-center). Otherwise, it was created or modified by an [API Client](ctp:api:type:ApiClient) of your Project.
     */
    public bool $isPlatformClient;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymousId' => is_string($value) ? $this->anonymousId = $value : parent::assignMember($name, $value),
            'clientId' => is_string($value) ? $this->clientId = $value : parent::assignMember($name, $value),
            'externalUserId' => is_string($value) ? $this->externalUserId = $value : parent::assignMember($name, $value),
            'isPlatformClient' => is_bool($value) ? $this->isPlatformClient = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
