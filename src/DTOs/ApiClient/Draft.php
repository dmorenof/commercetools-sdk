<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ApiClient;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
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
     * Expiration time in seconds for each access token obtained by the APIClient. If not set, the default depends on the flow used to obtain the access token.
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
     * If set, the Client will be deleted after the specified amount of days.
     * Format: int64
     */
    public int $deleteDaysAfterCreation;
    /**
     * Name of the APIClient.
     */
    public string $name;
    /**
     * Inactivity expiration time in seconds for each refresh token obtained by the APIClient. The expiration time for refresh tokens is restarted each time the token is used. If not set the default value applies.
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

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accessTokenValiditySeconds' => is_int($value) ? $this->accessTokenValiditySeconds = $value : parent::assignMember($name, $value),
            'deleteDaysAfterCreation' => is_int($value) ? $this->deleteDaysAfterCreation = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'refreshTokenValiditySeconds' => is_int($value) ? $this->refreshTokenValiditySeconds = $value : parent::assignMember($name, $value),
            'scope' => is_string($value) ? $this->scope = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
