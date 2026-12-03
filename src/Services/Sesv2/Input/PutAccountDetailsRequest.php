<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ContactLanguage;
use Aws\Services\Sesv2\Shape\MailType;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * A request to submit new account details.
 */
final class PutAccountDetailsRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#PutAccountDetailsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAIL_TYPE;
    private static Schema $SCHEMA_WEBSITE_URL;
    private static Schema $SCHEMA_CONTACT_LANGUAGE;
    private static Schema $SCHEMA_USE_CASE_DESCRIPTION;
    private static Schema $SCHEMA_ADDITIONAL_CONTACT_EMAIL_ADDRESSES;
    private static Schema $SCHEMA_PRODUCTION_ACCESS_ENABLED;

    public readonly ?MailType $mailType;
    public readonly ?ContactLanguage $contactLanguage;

    /**
     * @param ?MailType $mailType The type of email your account will send.
     * @param ?string $websiteURL The URL of your website. This information helps us better understand the type of content
     *        that you plan to send.
     * @param ?ContactLanguage $contactLanguage The language you would prefer to be contacted with. The contact language can
     *        be one of EN or JA.
     * @param ?string $useCaseDescription A description of the types of email that you plan to send.
     * @param list<string>|null $additionalContactEmailAddresses
     * @param ?bool $productionAccessEnabled Indicates whether or not your account should have production access in the
     *        current Amazon Web Services Region. If the value is false, then your account is in the sandbox. When your
     * account is
     *        in the sandbox, you can only send email to verified identities. If the value is true, then your account has
     *        production access. When your account has production access, you can send email to any address. The sending
     * quota and
     *        maximum sending rate for your account vary based on your specific use case.
     */
    public function __construct(
        MailType|string|null $mailType = null,
        /** @sensitive */
        public readonly ?string $websiteURL = null,
        ContactLanguage|string|null $contactLanguage = null,
        /** @sensitive */
        public readonly ?string $useCaseDescription = null,
        /** @sensitive */
        public readonly ?array $additionalContactEmailAddresses = null,
        public readonly ?bool $productionAccessEnabled = null
    ) {
        $this->mailType = $mailType === null || $mailType instanceof MailType ? $mailType : MailType::fromValue($mailType);
        $this->contactLanguage = $contactLanguage === null || $contactLanguage instanceof ContactLanguage ? $contactLanguage : ContactLanguage::fromValue($contactLanguage);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::putAccountDetailsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAIL_TYPE = $m[0];
        self::$SCHEMA_WEBSITE_URL = $m[1];
        self::$SCHEMA_CONTACT_LANGUAGE = $m[2];
        self::$SCHEMA_USE_CASE_DESCRIPTION = $m[3];
        self::$SCHEMA_ADDITIONAL_CONTACT_EMAIL_ADDRESSES = $m[4];
        self::$SCHEMA_PRODUCTION_ACCESS_ENABLED = $m[5];
        return self::$SCHEMA = $s;
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->mailType)) {
            $serializer->serializeString(self::$SCHEMA_MAIL_TYPE, $this->mailType->value, 0);
        }
        if (isset($this->websiteURL)) {
            $serializer->serializeString(self::$SCHEMA_WEBSITE_URL, $this->websiteURL, 1);
        }
        if (isset($this->contactLanguage)) {
            $serializer->serializeString(self::$SCHEMA_CONTACT_LANGUAGE, $this->contactLanguage->value, 2);
        }
        if (isset($this->useCaseDescription)) {
            $serializer->serializeString(self::$SCHEMA_USE_CASE_DESCRIPTION, $this->useCaseDescription, 3);
        }
        if (isset($this->additionalContactEmailAddresses)) {
            $serializer->serializeList(self::$SCHEMA_ADDITIONAL_CONTACT_EMAIL_ADDRESSES, $this->additionalContactEmailAddresses, 4);
        }
        if (isset($this->productionAccessEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRODUCTION_ACCESS_ENABLED, $this->productionAccessEnabled, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->mailType,
            1 => $this->websiteURL,
            2 => $this->contactLanguage,
            3 => $this->useCaseDescription,
            4 => $this->additionalContactEmailAddresses,
            5 => $this->productionAccessEnabled,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->mailType,
            $this->websiteURL,
            $this->contactLanguage,
            $this->useCaseDescription,
            $this->additionalContactEmailAddresses,
            $this->productionAccessEnabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
