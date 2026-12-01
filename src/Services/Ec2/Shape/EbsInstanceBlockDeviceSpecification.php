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
 * Describes information used to set up an EBS volume specified in a block device mapping.
 */
final class EbsInstanceBlockDeviceSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EbsInstanceBlockDeviceSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;

    /**
     * @param ?string $volumeId The ID of the EBS volume.
     * @param ?bool $deleteOnTermination Indicates whether the volume is deleted on instance termination.
     */
    public function __construct(
        public readonly ?string $volumeId = null,
        public readonly ?bool $deleteOnTermination = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ebsInstanceBlockDeviceSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VOLUME_ID = $m[0];
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[1];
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
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 0);
        }
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->volumeId,
            1 => $this->deleteOnTermination,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->volumeId,
            $this->deleteOnTermination
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
