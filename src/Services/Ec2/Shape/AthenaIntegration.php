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
 * Describes integration options for Amazon Athena.
 */
final class AthenaIntegration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AthenaIntegration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INTEGRATION_RESULT_S3_DESTINATION_ARN;
    private static Schema $SCHEMA_PARTITION_LOAD_FREQUENCY;
    private static Schema $SCHEMA_PARTITION_START_DATE;
    private static Schema $SCHEMA_PARTITION_END_DATE;

    public readonly ?PartitionLoadFrequency $partitionLoadFrequency;

    /**
     * @param ?string $integrationResultS3DestinationArn The location in Amazon S3 to store the generated CloudFormation
     *        template.
     * @param ?PartitionLoadFrequency $partitionLoadFrequency The schedule for adding new partitions to the table.
     * @param ?float $partitionStartDate The start date for the partition.
     * @param ?float $partitionEndDate The end date for the partition.
     */
    public function __construct(
        public readonly ?string $integrationResultS3DestinationArn = null,
        PartitionLoadFrequency|string|null $partitionLoadFrequency = null,
        public readonly ?float $partitionStartDate = null,
        public readonly ?float $partitionEndDate = null
    ) {
        $this->partitionLoadFrequency = $partitionLoadFrequency === null || $partitionLoadFrequency instanceof PartitionLoadFrequency ? $partitionLoadFrequency : PartitionLoadFrequency::fromValue($partitionLoadFrequency);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::athenaIntegration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INTEGRATION_RESULT_S3_DESTINATION_ARN = $m[0];
        self::$SCHEMA_PARTITION_LOAD_FREQUENCY = $m[1];
        self::$SCHEMA_PARTITION_START_DATE = $m[2];
        self::$SCHEMA_PARTITION_END_DATE = $m[3];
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
        if (isset($this->integrationResultS3DestinationArn)) {
            $serializer->serializeString(self::$SCHEMA_INTEGRATION_RESULT_S3_DESTINATION_ARN, $this->integrationResultS3DestinationArn, 0);
        }
        if (isset($this->partitionLoadFrequency)) {
            $serializer->serializeString(self::$SCHEMA_PARTITION_LOAD_FREQUENCY, $this->partitionLoadFrequency->value, 1);
        }
        if (isset($this->partitionStartDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_PARTITION_START_DATE, $this->partitionStartDate, 2);
        }
        if (isset($this->partitionEndDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_PARTITION_END_DATE, $this->partitionEndDate, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->integrationResultS3DestinationArn,
            1 => $this->partitionLoadFrequency,
            2 => $this->partitionStartDate,
            3 => $this->partitionEndDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->integrationResultS3DestinationArn,
            $this->partitionLoadFrequency,
            $this->partitionStartDate,
            $this->partitionEndDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
