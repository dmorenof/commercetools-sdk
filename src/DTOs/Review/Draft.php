<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Review;

/**
 * When creating a new Review, at least one of `title`, `text` or `rating` should be set.
 */
final class Draft extends \SDKGenerator\Runtime\DTO
{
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
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    public \CommercetoolsSDK\DTOs\Customer\ResourceIdentifier $customer;
    /**
     * User-defined unique identifier for the Review.
     */
    public string $key;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $locale;
    /**
     * Rating of the targeted Product or Channel.
     * This rating can represent the number of stars, a percentage, or a like (+1)/dislike (-1).
     * A rating is used in the ratings statistics of the targeted object, unless the Review is in a State that does not have the role `ReviewIncludedInStatistics`.
     * Format: int32
     */
    public int $rating {
        set {
            $this->assigning('rating', $value);
            $this->rating = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $state;
    public \CommercetoolsSDK\DTOs\Review\Draft\TargetDTO $target;
    /**
     * Content of the Review.
     */
    public string $text;
    /**
     * Title of the Review.
     */
    public string $title;
    /**
     * If set, this value must be unique among Reviews.
     * For example, if you want to have only one Review per Customer and per Product, you can set the value to Customer `id` + Product `id`.
     */
    public string $uniquenessValue;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'authorName' => is_string($value) ? $this->authorName = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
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
