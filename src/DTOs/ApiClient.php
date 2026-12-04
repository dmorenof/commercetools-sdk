<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ApiClient extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'name',
        'scope',
    ];

    protected const array VALIDATION = [
        'accessTokenValiditySeconds' => [
            'minimum' => 3600,
            'maximum' => 604800,
            'format' => 'int32',
        ],
        'refreshTokenValiditySeconds' => [
            'minimum' => 30,
            'maximum' => 31536000,
            'format' => 'int32',
        ],
    ];

    /**
     * Expiration time in seconds for each access token obtained by the APIClient. Only present when set with the [APIClientDraft](ctp:api:type:ApiClientDraft). If not present, the default depends on the flow used to obtain the access token.
     *
     * - `10 800` seconds (3 hours) for [anonymous sessions](/api/authorization#tokens-for-anonymous-sessions).
     * - `172 800` seconds (48 hours) for other flows.
     * Format: int32
     */
    public int $accessTokenValiditySeconds {
        set {
            $this->assigning('accessTokenValiditySeconds', $value);
            $this->accessTokenValiditySeconds = $value;
        }
    }
    /**
     * Date and time (UTC) the APIClient was initially created.
     * Format: date-time
     */
    public string $createdAt;
    /**
     * If set, the Client will be deleted on (or shortly after) this point in time.
     * Format: date-time
     */
    public string $deleteAt;
    /**
     * The OAuth2 `client_id` that can be used to [obtain an access token](/api/authorization#request-an-access-token-using-the-internal-oauth-20-service).
     */
    public string $id;
    /**
     * Date of the last day this APIClient was used to [obtain an access token](/api/authorization#request-an-access-token-using-the-internal-oauth-20-service).
     * Format: date
     */
    public string $lastUsedAt;
    /**
     * Name of the APIClient.
     */
    public string $name;
    /**
     * Inactivity expiration time in seconds for each refresh token obtained by the APIClient. Only present when set with the [APIClientDraft](ctp:api:type:ApiClientDraft). If not present the default value applies.
     * Format: int32
     */
    public int $refreshTokenValiditySeconds {
        set {
            $this->assigning('refreshTokenValiditySeconds', $value);
            $this->refreshTokenValiditySeconds = $value;
        }
    }
    /**
     * Whitespace-separated list of [OAuth scopes](/api/scopes) that can be used when [obtaining an access token](/api/authorization#request-an-access-token-using-the-internal-oauth-20-service).
     */
    public string $scope;
    /**
     * Only shown once in the response of creating the APIClient.
     * This is the OAuth2 `client_secret` that can be used to [obtain an access token](/api/authorization#request-an-access-token-using-the-internal-oauth-20-service).
     */
    public string $secret;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accessTokenValiditySeconds' => is_int($value) ? $this->accessTokenValiditySeconds = $value : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'deleteAt' => is_string($value) ? $this->deleteAt = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'lastUsedAt' => is_string($value) ? $this->lastUsedAt = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'refreshTokenValiditySeconds' => is_int($value) ? $this->refreshTokenValiditySeconds = $value : parent::assignMember($name, $value),
            'scope' => is_string($value) ? $this->scope = $value : parent::assignMember($name, $value),
            'secret' => is_string($value) ? $this->secret = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
