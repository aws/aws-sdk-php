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
 * Information about the instances to which the volume is attached.
 */
final class VolumeStatusAttachmentStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VolumeStatusAttachmentStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IO_PERFORMANCE;
    private static Schema $SCHEMA_INSTANCE_ID;

    /**
     * @param ?string $ioPerformance The maximum IOPS supported by the attached instance.
     * @param ?string $instanceId The ID of the attached instance.
     */
    public function __construct(
        public readonly ?string $ioPerformance = null,
        public readonly ?string $instanceId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumeStatusAttachmentStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IO_PERFORMANCE = $m[0];
        self::$SCHEMA_INSTANCE_ID = $m[1];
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
        if (isset($this->ioPerformance)) {
            $serializer->serializeString(self::$SCHEMA_IO_PERFORMANCE, $this->ioPerformance, 0);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ioPerformance,
            1 => $this->instanceId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ioPerformance,
            $this->instanceId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
