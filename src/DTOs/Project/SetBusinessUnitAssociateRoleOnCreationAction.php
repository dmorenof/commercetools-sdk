<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Project;

final class SetBusinessUnitAssociateRoleOnCreationAction extends \CommercetoolsSDK\DTOs\Project\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'associateRole',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\AssociateRole\ResourceIdentifier $associateRole;
}
