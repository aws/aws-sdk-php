<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetMFADeviceResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetMFADeviceResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERIAL_NUMBER;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_ENABLE_DATE;
    private static Schema $SCHEMA_CERTIFICATIONS;

    /**
     * @param ?string $serialNumber Serial number that uniquely identifies the MFA device. For this API, we only accept FIDO
     *        security key ARNs.
     * @param ?string $userName The friendly name identifying the user.
     * @param ?float $enableDate The date that a specified user's MFA device was first enabled.
     * @param array<string, string>|null $certifications
     */
    public function __construct(
        public readonly ?string $serialNumber = null,
        public readonly ?string $userName = null,
        public readonly ?float $enableDate = null,
        public readonly ?array $certifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getMFADeviceResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERIAL_NUMBER = $m[0];
        self::$SCHEMA_USER_NAME = $m[1];
        self::$SCHEMA_ENABLE_DATE = $m[2];
        self::$SCHEMA_CERTIFICATIONS = $m[3];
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
        if (isset($this->serialNumber)) {
            $serializer->serializeString(self::$SCHEMA_SERIAL_NUMBER, $this->serialNumber, 0);
        }
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 1);
        }
        if (isset($this->enableDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ENABLE_DATE, $this->enableDate, 2);
        }
        if (isset($this->certifications)) {
            $serializer->serializeMap(self::$SCHEMA_CERTIFICATIONS, $this->certifications, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serialNumber,
            1 => $this->userName,
            2 => $this->enableDate,
            3 => $this->certifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serialNumber,
            $this->userName,
            $this->enableDate,
            $this->certifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
