<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a block device mapping.
 */
final class InstanceBlockDeviceMapping implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceBlockDeviceMapping';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEVICE_NAME;
    private static Schema $SCHEMA_EBS;

    /**
     * @param ?string $deviceName The device name.
     * @param ?EbsInstanceBlockDevice $ebs Parameters used to automatically set up EBS volumes when the instance is
     *        launched.
     */
    public function __construct(
        public readonly ?string $deviceName = null,
        public readonly ?EbsInstanceBlockDevice $ebs = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceBlockDeviceMapping();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEVICE_NAME = $m[0];
        self::$SCHEMA_EBS = $m[1];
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
        if (isset($this->deviceName)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_NAME, $this->deviceName, 0);
        }
        if (isset($this->ebs)) {
            $serializer->serializeStruct(self::$SCHEMA_EBS, $this->ebs, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deviceName,
            1 => $this->ebs,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deviceName,
            $this->ebs
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
