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
 * Describes the volume status.
 */
final class VolumeStatusItem implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VolumeStatusItem';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACTIONS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_EVENTS;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_VOLUME_STATUS;
    private static Schema $SCHEMA_ATTACHMENT_STATUSES;
    private static Schema $SCHEMA_INITIALIZATION_STATUS_DETAILS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_MULTI_AVAILABILITY_ZONE_STATUS_DETAILS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\VolumeStatusAction>|null $actions
     * @param ?string $availabilityZone The Availability Zone of the volume.
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost.
     * @param list<\Aws\Services\Ec2\Shape\VolumeStatusEvent>|null $events
     * @param ?string $volumeId The volume ID.
     * @param ?VolumeStatusInfo $volumeStatus The volume status.
     * @param list<\Aws\Services\Ec2\Shape\VolumeStatusAttachmentStatus>|null $attachmentStatuses
     * @param ?InitializationStatusDetails $initializationStatusDetails Information about the volume initialization. It can
     *        take up to 5 minutes for the volume initialization information to be updated. Only available for volumes
     * created from
     *        snapshots. Not available for empty volumes created without a snapshot. For more information, see Initialize
     * Amazon
     *        EBS volumes.
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     * @param ?OperatorResponse $operator The service provider that manages the resource.
     * @param ?MultiAvailabilityZoneStatusDetails $multiAvailabilityZoneStatusDetails The status information related to the
     *        Multi-Availability Zone volume. Returned only for Multi-Availability Zone volumes.
     */
    public function __construct(
        public readonly ?array $actions = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $outpostArn = null,
        public readonly ?array $events = null,
        public readonly ?string $volumeId = null,
        public readonly ?VolumeStatusInfo $volumeStatus = null,
        public readonly ?array $attachmentStatuses = null,
        public readonly ?InitializationStatusDetails $initializationStatusDetails = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?MultiAvailabilityZoneStatusDetails $multiAvailabilityZoneStatusDetails = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumeStatusItem();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACTIONS = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[1];
        self::$SCHEMA_OUTPOST_ARN = $m[2];
        self::$SCHEMA_EVENTS = $m[3];
        self::$SCHEMA_VOLUME_ID = $m[4];
        self::$SCHEMA_VOLUME_STATUS = $m[5];
        self::$SCHEMA_ATTACHMENT_STATUSES = $m[6];
        self::$SCHEMA_INITIALIZATION_STATUS_DETAILS = $m[7];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[8];
        self::$SCHEMA_OPERATOR = $m[9];
        self::$SCHEMA_MULTI_AVAILABILITY_ZONE_STATUS_DETAILS = $m[10];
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
        if (isset($this->actions)) {
            $serializer->serializeList(self::$SCHEMA_ACTIONS, $this->actions, 0);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 1);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 2);
        }
        if (isset($this->events)) {
            $serializer->serializeList(self::$SCHEMA_EVENTS, $this->events, 3);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 4);
        }
        if (isset($this->volumeStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_VOLUME_STATUS, $this->volumeStatus, 5);
        }
        if (isset($this->attachmentStatuses)) {
            $serializer->serializeList(self::$SCHEMA_ATTACHMENT_STATUSES, $this->attachmentStatuses, 6);
        }
        if (isset($this->initializationStatusDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_INITIALIZATION_STATUS_DETAILS, $this->initializationStatusDetails, 7);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 8);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 9);
        }
        if (isset($this->multiAvailabilityZoneStatusDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_MULTI_AVAILABILITY_ZONE_STATUS_DETAILS, $this->multiAvailabilityZoneStatusDetails, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->actions,
            1 => $this->availabilityZone,
            2 => $this->outpostArn,
            3 => $this->events,
            4 => $this->volumeId,
            5 => $this->volumeStatus,
            6 => $this->attachmentStatuses,
            7 => $this->initializationStatusDetails,
            8 => $this->availabilityZoneId,
            9 => $this->operator,
            10 => $this->multiAvailabilityZoneStatusDetails,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->actions,
            $this->availabilityZone,
            $this->outpostArn,
            $this->events,
            $this->volumeId,
            $this->volumeStatus,
            $this->attachmentStatuses,
            $this->initializationStatusDetails,
            $this->availabilityZoneId,
            $this->operator,
            $this->multiAvailabilityZoneStatusDetails
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
