<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class FailoverVolumesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FailoverVolumesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $volumeId The ID of the Multi-AZ volume to fail over. The Multi-AZ volume's active replica must be in
     *        the Availability Zone specified by SourceActiveAvailabilityZone or SourceActiveAvailabilityZoneId. Either
     * VolumeId or
     *        InstanceId must be specified, but not both.
     * @param ?string $instanceId The ID of the instance. The instance must be in the Availability Zone specified by
     *        SourceActiveAvailabilityZone or SourceActiveAvailabilityZoneId. EBS fails over all Multi-AZ volumes that are
     * attached
     *        to the instance and have their active replica in the specified Availability Zone. Either VolumeId or
     * InstanceId must
     *        be specified, but not both.
     * @param ?string $sourceActiveAvailabilityZone The name of the Availability Zone that the volume's active replica is
     *        in, or that the instance is in. For example, us-east-1a. Either SourceActiveAvailabilityZone or
     *        SourceActiveAvailabilityZoneId must be specified, but not both.
     * @param ?string $sourceActiveAvailabilityZoneId The ID of the Availability Zone that the volume's active replica is
     *        in, or that the instance is in. For example, use1-az1. Either SourceActiveAvailabilityZone or
     *        SourceActiveAvailabilityZoneId must be specified, but not both.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $volumeId = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $sourceActiveAvailabilityZone = null,
        public readonly ?string $sourceActiveAvailabilityZoneId = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::failoverVolumesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VOLUME_ID = $m[0];
        self::$SCHEMA_INSTANCE_ID = $m[1];
        self::$SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE = $m[2];
        self::$SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE_ID = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 1);
        }
        if (isset($this->sourceActiveAvailabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE, $this->sourceActiveAvailabilityZone, 2);
        }
        if (isset($this->sourceActiveAvailabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE_ID, $this->sourceActiveAvailabilityZoneId, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->volumeId,
            1 => $this->instanceId,
            2 => $this->sourceActiveAvailabilityZone,
            3 => $this->sourceActiveAvailabilityZoneId,
            4 => $this->dryRun,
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
            $this->instanceId,
            $this->sourceActiveAvailabilityZone,
            $this->sourceActiveAvailabilityZoneId,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
