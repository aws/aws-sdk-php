<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains information about an MFA device. This data type is used as a response element in the ListMFADevices
 * operation.
 */
final class MFADevice implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#MFADevice';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_SERIAL_NUMBER;
    private static Schema $SCHEMA_ENABLE_DATE;

    /**
     * @param ?string $userName The user with whom the MFA device is associated.
     * @param ?string $serialNumber The serial number that uniquely identifies the MFA device. For virtual MFA devices, the
     *        serial number is the device ARN.
     * @param ?float $enableDate The date when the MFA device was enabled for the user.
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?string $serialNumber = null,
        public readonly ?float $enableDate = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::mFADevice();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_SERIAL_NUMBER = $m[1];
        self::$SCHEMA_ENABLE_DATE = $m[2];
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
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 0);
        }
        if (isset($this->serialNumber)) {
            $serializer->serializeString(self::$SCHEMA_SERIAL_NUMBER, $this->serialNumber, 1);
        }
        if (isset($this->enableDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ENABLE_DATE, $this->enableDate, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->serialNumber,
            2 => $this->enableDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->userName,
            $this->serialNumber,
            $this->enableDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
