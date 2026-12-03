<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

/** @extends \Dmorenof\SdkRuntime\Map<\CommercetoolsSDK\Collections\KeywordsValueCollection> */
final class Keywords extends \Dmorenof\SdkRuntime\Map
{
    protected const string VALUE_TYPE = '\\CommercetoolsSDK\\Collections\\KeywordsValueCollection';
    protected const bool VALUE_NULLABLE = false;
}
