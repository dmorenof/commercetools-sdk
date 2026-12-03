<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class Review extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'includedInStatistics',
        'lastModifiedAt',
        'version',
    ];

    protected const array VALIDATION = [
        'rating' => [
            'minimum' => -100,
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    /**
     * Name of the author.
     */
    public string $authorName;
    public \CommercetoolsSDK\DTOs\CreatedBy $createdBy;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    /**
     * Indicates if this Review is taken into account in the ratings statistics of the target.
     * A Review is per default used in the statistics, unless the Review is in a state that does not have the [role](ctp:api:type:StateRoleEnum) `ReviewIncludedInStatistics`.
     * If the role of a [State](ctp:api:type:State) is modified after the calculation of this field, the calculation is not updated.
     */
    public bool $includedInStatistics;
    /**
     * User-defined unique identifier of the Review.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LastModifiedBy $lastModifiedBy;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $locale;
    /**
     * Rating of the Product or Channel.
     * Format: int32
     */
    public int $rating {
        set {
            $this->assigning('rating', $value);
            $this->rating = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\State\Reference $state;
    public \CommercetoolsSDK\DTOs\Review\TargetDTO $target;
    /**
     * Content of the Review.
     */
    public string $text;
    /**
     * Title of the Review.
     */
    public string $title;
    /**
     * Must be unique among Reviews. For example, if this value is set to Customer `id` + Product `id`, only one Review per Customer and per Product is allowed.
     */
    public string $uniquenessValue;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authorName' => is_string($value) ? $this->authorName = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'includedInStatistics' => is_bool($value) ? $this->includedInStatistics = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'locale' => is_string($value) ? $this->locale = $value : parent::assignMember($name, $value),
            'rating' => is_int($value) ? $this->rating = $value : parent::assignMember($name, $value),
            'text' => is_string($value) ? $this->text = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            'uniquenessValue' => is_string($value) ? $this->uniquenessValue = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
