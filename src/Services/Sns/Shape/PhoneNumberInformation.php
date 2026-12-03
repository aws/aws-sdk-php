<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Shape;

use Aws\Services\Sns\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * A list of phone numbers and their metadata.
 */
final class PhoneNumberInformation implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#PhoneNumberInformation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREATED_AT;
    private static Schema $SCHEMA_PHONE_NUMBER;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_ISO2_COUNTRY_CODE;
    private static Schema $SCHEMA_ROUTE_TYPE;
    private static Schema $SCHEMA_NUMBER_CAPABILITIES;

    public readonly ?RouteType $routeType;

    /**
     * @param ?float $createdAt The date and time when the phone number was created.
     * @param ?string $phoneNumber The phone number.
     * @param ?string $status The status of the phone number.
     * @param ?string $iso2CountryCode The two-character code for the country or region, in ISO 3166-1 alpha-2 format.
     * @param ?RouteType $routeType The list of supported routes.
     * @param list<\Aws\Services\Sns\Shape\NumberCapability>|null $numberCapabilities
     */
    public function __construct(
        public readonly ?float $createdAt = null,
        /** @sensitive */
        public readonly ?string $phoneNumber = null,
        public readonly ?string $status = null,
        public readonly ?string $iso2CountryCode = null,
        RouteType|string|null $routeType = null,
        public readonly ?array $numberCapabilities = null
    ) {
        $this->routeType = $routeType === null || $routeType instanceof RouteType ? $routeType : RouteType::fromValue($routeType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::phoneNumberInformation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREATED_AT = $m[0];
        self::$SCHEMA_PHONE_NUMBER = $m[1];
        self::$SCHEMA_STATUS = $m[2];
        self::$SCHEMA_ISO2_COUNTRY_CODE = $m[3];
        self::$SCHEMA_ROUTE_TYPE = $m[4];
        self::$SCHEMA_NUMBER_CAPABILITIES = $m[5];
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
        if (isset($this->createdAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_AT, $this->createdAt, 0);
        }
        if (isset($this->phoneNumber)) {
            $serializer->serializeString(self::$SCHEMA_PHONE_NUMBER, $this->phoneNumber, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status, 2);
        }
        if (isset($this->iso2CountryCode)) {
            $serializer->serializeString(self::$SCHEMA_ISO2_COUNTRY_CODE, $this->iso2CountryCode, 3);
        }
        if (isset($this->routeType)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_TYPE, $this->routeType->value, 4);
        }
        if (isset($this->numberCapabilities)) {
            $serializer->serializeList(self::$SCHEMA_NUMBER_CAPABILITIES, $this->numberCapabilities, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->createdAt,
            1 => $this->phoneNumber,
            2 => $this->status,
            3 => $this->iso2CountryCode,
            4 => $this->routeType,
            5 => $this->numberCapabilities,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->createdAt,
            $this->phoneNumber,
            $this->status,
            $this->iso2CountryCode,
            $this->routeType,
            $this->numberCapabilities
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
