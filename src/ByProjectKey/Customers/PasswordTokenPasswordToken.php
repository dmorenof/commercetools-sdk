<?php

declare(strict_types=1);

namespace CommercetoolsSDK\ByProjectKey\Customers;

final class PasswordTokenPasswordToken extends \CommercetoolsSDK\CommercetoolsComposableCommerceAPISDK
{
    /** GET /{projectKey}/customers/password-token={passwordToken} [operationId: get.by.projectKey.customers.password-token={passwordToken}] */
    /**
     * Get Customer by password token
     *
     * Use this method to retrieve the details of a global Customer by using the password token during their [password reset process](/api/customers-apis-overview#customer-password-reset).
     */
    public static function get(\CommercetoolsSDK\PathParams\ByProjectKey\Customers\PasswordTokenPasswordToken $identifier, ?\CommercetoolsSDK\GetParams\ByProjectKey\Customers\PasswordTokenPasswordToken $params = null): \CommercetoolsSDK\DTOs\Customer
    {
        return self::client()->resource(\CommercetoolsSDK\Resources\ByProjectKey\Customers\PasswordTokenPasswordToken::class)->get($identifier, $params);
    }
}
