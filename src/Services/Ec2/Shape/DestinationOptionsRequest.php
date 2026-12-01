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
 * Describes the destination options for a flow log.
 */
final class DestinationOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DestinationOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FILE_FORMAT;
    private static Schema $SCHEMA_HIVE_COMPATIBLE_PARTITIONS;
    private static Schema $SCHEMA_PER_HOUR_PARTITION;

    public readonly ?DestinationFileFormat $fileFormat;

    /**
     * @param ?DestinationFileFormat $fileFormat The format for the flow log. The default is plain-text.
     * @param ?bool $hiveCompatiblePartitions Indicates whether to use Hive-compatible prefixes for flow logs stored in
     *        Amazon S3. The default is false.
     * @param ?bool $perHourPartition Indicates whether to partition the flow log per hour. This reduces the cost and
     *        response time for queries. The default is false.
     */
    public function __construct(
        DestinationFileFormat|string|null $fileFormat = null,
        public readonly ?bool $hiveCompatiblePartitions = null,
        public readonly ?bool $perHourPartition = null
    ) {
        $this->fileFormat = $fileFormat === null || $fileFormat instanceof DestinationFileFormat ? $fileFormat : DestinationFileFormat::fromValue($fileFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::destinationOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FILE_FORMAT = $m[0];
        self::$SCHEMA_HIVE_COMPATIBLE_PARTITIONS = $m[1];
        self::$SCHEMA_PER_HOUR_PARTITION = $m[2];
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
        if (isset($this->fileFormat)) {
            $serializer->serializeString(self::$SCHEMA_FILE_FORMAT, $this->fileFormat->value, 0);
        }
        if (isset($this->hiveCompatiblePartitions)) {
            $serializer->serializeBoolean(self::$SCHEMA_HIVE_COMPATIBLE_PARTITIONS, $this->hiveCompatiblePartitions, 1);
        }
        if (isset($this->perHourPartition)) {
            $serializer->serializeBoolean(self::$SCHEMA_PER_HOUR_PARTITION, $this->perHourPartition, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fileFormat,
            1 => $this->hiveCompatiblePartitions,
            2 => $this->perHourPartition,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fileFormat,
            $this->hiveCompatiblePartitions,
            $this->perHourPartition
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
