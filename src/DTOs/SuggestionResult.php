<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/** @extends \Dmorenof\SdkRuntime\Map<\CommercetoolsSDK\Collections\ResultValueCollection> */
final class SuggestionResult extends \Dmorenof\SdkRuntime\Map
{
    protected const string VALUE_TYPE = '\\CommercetoolsSDK\\Collections\\ResultValueCollection';
    protected const bool VALUE_NULLABLE = false;
}
