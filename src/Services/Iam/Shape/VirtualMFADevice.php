<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Contains information about a virtual MFA device.
 */
final class VirtualMFADevice implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#VirtualMFADevice';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERIAL_NUMBER;
    private static Schema $SCHEMA_BASE32_STRING_SEED;
    private static Schema $SCHEMA_QR_CODE_PNG;
    private static Schema $SCHEMA_USER;
    private static Schema $SCHEMA_ENABLE_DATE;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $serialNumber The serial number associated with VirtualMFADevice.
     * @param ?string $base32StringSeed The base32 seed defined as specified in RFC3548. The Base32StringSeed is
     *        base32-encoded.
     * @param ?string $qRCodePNG A QR code PNG image that encodes
     *        otpauth://totp/$virtualMFADeviceName@$AccountName?secret=$Base32String where $virtualMFADeviceName is one of
     * the
     *        create call arguments. AccountName is the user name if set (otherwise, the account ID otherwise), and
     * Base32String is
     *        the seed in base32 format. The Base32String value is base64-encoded.
     * @param ?User $user The IAM user associated with this virtual MFA device.
     * @param ?float $enableDate The date and time on which the virtual MFA device was enabled.
     * @param list<\Aws\Services\Iam\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $serialNumber = null,
        /** @sensitive */
        public readonly ?string $base32StringSeed = null,
        /** @sensitive */
        public readonly ?string $qRCodePNG = null,
        public readonly ?User $user = null,
        public readonly ?float $enableDate = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualMFADevice();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERIAL_NUMBER = $m[0];
        self::$SCHEMA_BASE32_STRING_SEED = $m[1];
        self::$SCHEMA_QR_CODE_PNG = $m[2];
        self::$SCHEMA_USER = $m[3];
        self::$SCHEMA_ENABLE_DATE = $m[4];
        self::$SCHEMA_TAGS = $m[5];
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
        if (isset($this->base32StringSeed)) {
            $serializer->serializeBlob(self::$SCHEMA_BASE32_STRING_SEED, $this->base32StringSeed, 1);
        }
        if (isset($this->qRCodePNG)) {
            $serializer->serializeBlob(self::$SCHEMA_QR_CODE_PNG, $this->qRCodePNG, 2);
        }
        if (isset($this->user)) {
            $serializer->serializeStruct(self::$SCHEMA_USER, $this->user, 3);
        }
        if (isset($this->enableDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ENABLE_DATE, $this->enableDate, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serialNumber,
            1 => $this->base32StringSeed,
            2 => $this->qRCodePNG,
            3 => $this->user,
            4 => $this->enableDate,
            5 => $this->tags,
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
            $this->base32StringSeed,
            $this->qRCodePNG,
            $this->user,
            $this->enableDate,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
