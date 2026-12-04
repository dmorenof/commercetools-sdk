<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Base;

/**
 * Polymorphic base type that represents a postal address and contact details.
 * Depending on the read or write action, it can be either [Address](ctp:api:type:Address) or [AddressDraft](ctp:api:type:AddressDraft) that
 * only differ in the data type for the optional `custom` field.
 */
class Address extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'country',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Further information on the Address.
     */
    public string $additionalAddressInfo;
    /**
     * Further information on the street address.
     */
    public string $additionalStreetInfo;
    /**
     * Number or name of the apartment.
     */
    public string $apartment;
    /**
     * Number or name of the building.
     */
    public string $building;
    /**
     * Name of the city.
     */
    public string $city;
    /**
     * Name of the company.
     */
    public string $company;
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    /**
     * Name of the department.
     */
    public string $department;
    /**
     * Email address of the contact.
     */
    public string $email;
    /**
     * ID for the contact used in an external system.
     */
    public string $externalId;
    /**
     * Fax number of the contact.
     */
    public string $fax;
    /**
     * Given name (first name) of the contact.
     */
    public string $firstName;
    /**
     * Unique identifier of the Address.
     *
     * It is not recommended to set it manually since the API overwrites this ID when creating an Address for a [Customer](ctp:api:type:Customer).
     * Use `key` instead and omit this field from the request to let the API generate the ID for the Address.
     */
    public string $id;
    /**
     * User-defined identifier of the Address. Must be unique among the addresses in a [BusinessUnit](ctp:api:type:BusinessUnit), [Customer](ctp:api:type:Customer), or in the `itemShippingAddresses` (LineItem-specific addresses) of a [Cart](ctp:api:type:Cart), [Order](ctp:api:type:Order), [QuoteRequest](ctp:api:type:QuoteRequest), or [Quote](ctp:api:type:Quote).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Family name (last name) of the contact.
     */
    public string $lastName;
    /**
     * Mobile phone number of the contact.
     */
    public string $mobile;
    /**
     * Post office box number.
     */
    public string $pOBox;
    /**
     * Phone number of the contact.
     */
    public string $phone;
    /**
     * Postal code.
     */
    public string $postalCode;
    /**
     * Name of the region.
     */
    public string $region;
    /**
     * Salutation of the contact, for example 'Mr.' or 'Ms.'
     */
    public string $salutation;
    /**
     * Name of the state, for example, Colorado.
     */
    public string $state;
    /**
     * Name of the street.
     */
    public string $streetName;
    /**
     * Street number.
     */
    public string $streetNumber;
    /**
     * Title of the contact, for example 'Dr.'
     */
    public string $title;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additionalAddressInfo' => is_string($value) ? $this->additionalAddressInfo = $value : parent::assignMember($name, $value),
            'additionalStreetInfo' => is_string($value) ? $this->additionalStreetInfo = $value : parent::assignMember($name, $value),
            'apartment' => is_string($value) ? $this->apartment = $value : parent::assignMember($name, $value),
            'building' => is_string($value) ? $this->building = $value : parent::assignMember($name, $value),
            'city' => is_string($value) ? $this->city = $value : parent::assignMember($name, $value),
            'company' => is_string($value) ? $this->company = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'department' => is_string($value) ? $this->department = $value : parent::assignMember($name, $value),
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'externalId' => is_string($value) ? $this->externalId = $value : parent::assignMember($name, $value),
            'fax' => is_string($value) ? $this->fax = $value : parent::assignMember($name, $value),
            'firstName' => is_string($value) ? $this->firstName = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lastName' => is_string($value) ? $this->lastName = $value : parent::assignMember($name, $value),
            'mobile' => is_string($value) ? $this->mobile = $value : parent::assignMember($name, $value),
            'pOBox' => is_string($value) ? $this->pOBox = $value : parent::assignMember($name, $value),
            'phone' => is_string($value) ? $this->phone = $value : parent::assignMember($name, $value),
            'postalCode' => is_string($value) ? $this->postalCode = $value : parent::assignMember($name, $value),
            'region' => is_string($value) ? $this->region = $value : parent::assignMember($name, $value),
            'salutation' => is_string($value) ? $this->salutation = $value : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = $value : parent::assignMember($name, $value),
            'streetName' => is_string($value) ? $this->streetName = $value : parent::assignMember($name, $value),
            'streetNumber' => is_string($value) ? $this->streetNumber = $value : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
